@php
    $wellTestTypesJson = collect($wellTestTypes ?? [])->map(function ($type) {
        return [
            'id' => $type->id,
            'code' => $type->code ?? '',
            'name' => $type->name ?? '',
            'fields_schema' => $type->fields_schema ?? ['sections' => []],
        ];
    })->values();

    $initialDynamicValues = old('values', data_get($wellTest ?? null, 'dynamic_values', []));
    if (!is_array($initialDynamicValues)) {
        $initialDynamicValues = [];
    }
    $validationErrorsJson = $errors->getBag('default')->toArray();
@endphp

<script>
(function () {
    'use strict';

    const WELL_TEST_TYPES = @json($wellTestTypesJson);
    const INITIAL_VALUES = @json($initialDynamicValues);
    const VALIDATION_ERRORS = @json($validationErrorsJson);

    const stateValues = Object.assign({}, INITIAL_VALUES);
    let currentCalculatedFields = [];
    const compiledFormulas = Object.create(null);

    function escapeHtml(str) {
        return String(str ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    // -------------------------------------------------------------------------
    // Safe Recursive-Descent Formula Parser & Evaluator (no eval / no Function)
    // Supports: +, -, *, /, unary +/-, (), >, >=, <, <=, ==, !=, cond ? a : b
    // -------------------------------------------------------------------------
    function tokenize(expr) {
        const tokens = [];
        let i = 0;
        const len = expr.length;

        while (i < len) {
            const ch = expr[i];

            if (/\s/.test(ch)) {
                i++;
                continue;
            }

            const twoChar = expr.slice(i, i + 2);
            if (twoChar === '>=' || twoChar === '<=' || twoChar === '==' || twoChar === '!=') {
                tokens.push({ type: 'op', value: twoChar });
                i += 2;
                continue;
            }

            if ('+-*/()?:><'.indexOf(ch) !== -1) {
                tokens.push({ type: ch === '(' || ch === ')' ? ch : 'op', value: ch });
                i++;
                continue;
            }

            if (/\d/.test(ch) || (ch === '.' && i + 1 < len && /\d/.test(expr[i + 1]))) {
                let numStr = '';
                let dotCount = 0;
                while (i < len && (/\d/.test(expr[i]) || (expr[i] === '.' && dotCount === 0))) {
                    if (expr[i] === '.') dotCount++;
                    numStr += expr[i++];
                }
                tokens.push({ type: 'num', value: parseFloat(numStr) });
                continue;
            }

            if (/[A-Za-z_]/.test(ch)) {
                let id = '';
                while (i < len && /[A-Za-z0-9_]/.test(expr[i])) {
                    id += expr[i++];
                }
                tokens.push({ type: 'id', value: id });
                continue;
            }

            throw new Error('Unexpected character in formula: ' + ch);
        }

        return tokens;
    }

    function parseFormula(expr) {
        if (compiledFormulas[expr] !== undefined) {
            return compiledFormulas[expr];
        }

        try {
            const tokens = tokenize(expr);
            let pos = 0;

            function peek() {
                return tokens[pos] || null;
            }

            function consume() {
                return tokens[pos++];
            }

            function parseTernary() {
                const cond = parseComparison();
                const tok = peek();
                if (tok && tok.type === 'op' && tok.value === '?') {
                    consume();
                    const consequent = parseTernary();
                    const colon = peek();
                    if (!colon || colon.type !== 'op' || colon.value !== ':') {
                        throw new Error('Expected ":" in ternary expression');
                    }
                    consume();
                    const alternate = parseTernary();
                    return { type: 'ternary', cond: cond, consequent: consequent, alternate: alternate };
                }
                return cond;
            }

            function parseComparison() {
                let left = parseAdditive();
                const tok = peek();
                if (tok && tok.type === 'op' && ['>', '>=', '<', '<=', '==', '!='].indexOf(tok.value) !== -1) {
                    consume();
                    const right = parseAdditive();
                    left = { type: 'bin', op: tok.value, left: left, right: right };
                }
                return left;
            }

            function parseAdditive() {
                let left = parseMultiplicative();
                while (true) {
                    const tok = peek();
                    if (tok && tok.type === 'op' && (tok.value === '+' || tok.value === '-')) {
                        consume();
                        const right = parseMultiplicative();
                        left = { type: 'bin', op: tok.value, left: left, right: right };
                    } else {
                        break;
                    }
                }
                return left;
            }

            function parseMultiplicative() {
                let left = parseUnary();
                while (true) {
                    const tok = peek();
                    if (tok && tok.type === 'op' && (tok.value === '*' || tok.value === '/')) {
                        consume();
                        const right = parseUnary();
                        left = { type: 'bin', op: tok.value, left: left, right: right };
                    } else {
                        break;
                    }
                }
                return left;
            }

            function parseUnary() {
                const tok = peek();
                if (tok && tok.type === 'op' && (tok.value === '+' || tok.value === '-')) {
                    consume();
                    return { type: 'unary', op: tok.value, expr: parseUnary() };
                }
                return parsePrimary();
            }

            function parsePrimary() {
                const tok = peek();
                if (!tok) {
                    throw new Error('Unexpected end of formula');
                }
                if (tok.type === 'num') {
                    consume();
                    return { type: 'num', value: tok.value };
                }
                if (tok.type === 'id') {
                    consume();
                    return { type: 'id', name: tok.value };
                }
                if (tok.type === '(') {
                    consume();
                    const node = parseTernary();
                    const closing = peek();
                    if (!closing || closing.type !== ')') {
                        throw new Error('Expected closing ")"');
                    }
                    consume();
                    return node;
                }
                throw new Error('Unexpected token: ' + tok.value);
            }

            const ast = parseTernary();
            if (pos !== tokens.length) {
                throw new Error('Unexpected trailing token');
            }

            const deps = new Set();
            (function collectDeps(node) {
                if (!node) return;
                if (node.type === 'id') {
                    deps.add(node.name);
                } else if (node.type === 'unary') {
                    collectDeps(node.expr);
                } else if (node.type === 'bin') {
                    collectDeps(node.left);
                    collectDeps(node.right);
                } else if (node.type === 'ternary') {
                    collectDeps(node.cond);
                    collectDeps(node.consequent);
                    collectDeps(node.alternate);
                }
            })(ast);

            const compiled = { ast: ast, deps: Array.from(deps) };
            compiledFormulas[expr] = compiled;
            return compiled;
        } catch (e) {
            compiledFormulas[expr] = null;
            return null;
        }
    }

    function evalAst(node, ctx) {
        switch (node.type) {
            case 'num':
                return node.value;
            case 'id':
                return Object.prototype.hasOwnProperty.call(ctx, node.name) ? ctx[node.name] : 0;
            case 'unary': {
                const v = evalAst(node.expr, ctx);
                return node.op === '-' ? -v : +v;
            }
            case 'bin': {
                const l = evalAst(node.left, ctx);
                const r = evalAst(node.right, ctx);
                switch (node.op) {
                    case '+': return l + r;
                    case '-': return l - r;
                    case '*': return l * r;
                    case '/': return (r === 0 || !Number.isFinite(r)) ? NaN : l / r;
                    case '>': return l > r ? 1 : 0;
                    case '>=': return l >= r ? 1 : 0;
                    case '<': return l < r ? 1 : 0;
                    case '<=': return l <= r ? 1 : 0;
                    case '==': return l === r ? 1 : 0;
                    case '!=': return l !== r ? 1 : 0;
                    default: return NaN;
                }
            }
            case 'ternary': {
                const cond = evalAst(node.cond, ctx);
                return cond ? evalAst(node.consequent, ctx) : evalAst(node.alternate, ctx);
            }
            default:
                return NaN;
        }
    }

    // -------------------------------------------------------------------------
    // Dynamic Field Rendering
    // -------------------------------------------------------------------------
    function parseFieldValidation(field) {
        const result = {
            type: field.type || 'text',
            step: field.step !== undefined && field.step !== null ? String(field.step) : null,
            min: field.min !== undefined && field.min !== null ? field.min : null,
            max: field.max !== undefined && field.max !== null ? field.max : null,
            required: field.required === true
        };

        const v = field.validation;
        if (v) {
            if (typeof v === 'object' && !Array.isArray(v)) {
                if (v.type) result.type = v.type;
                if (v.numeric || v.integer) result.type = 'number';
                if (v.step !== undefined && v.step !== null) result.step = String(v.step);
                if (v.min !== undefined && v.min !== null) result.min = v.min;
                if (v.max !== undefined && v.max !== null) result.max = v.max;
                if (v.required === true) result.required = true;
            } else {
                const rules = Array.isArray(v) ? v : String(v).split('|');
                rules.forEach(function (rule) {
                    const r = String(rule).trim();
                    if (r === 'required') result.required = true;
                    else if (r === 'numeric' || r === 'integer') result.type = 'number';
                    else if (r.indexOf('min:') === 0) result.min = r.slice(4);
                    else if (r.indexOf('max:') === 0) result.max = r.slice(4);
                    else if (r.indexOf('step:') === 0) result.step = r.slice(5);
                });
            }
        }

        if (result.type === 'number' && !result.step) {
            result.step = 'any';
        }
        if (field.mode === 'calculated') {
            result.type = 'number';
            result.step = 'any';
            result.required = false;
        }

        return result;
    }

    function normalizeSections(schema) {
        if (!schema || typeof schema !== 'object') return [];

        if (Array.isArray(schema.sections)) {
            return schema.sections.filter(function (s) {
                return s && Array.isArray(s.fields) && s.fields.length > 0;
            });
        }

        const sectionDefs = [
            { key: 'operational_params', title: 'Parámetros Operacionales de Pozo' },
            { key: 'lab_data', title: 'Datos Laboratorio' },
            { key: 'summary', title: 'Datos de la Prueba — Promedios @ Cond. Estand.' }
        ];

        return sectionDefs
            .filter(function (def) {
                return Array.isArray(schema[def.key]) && schema[def.key].length > 0;
            })
            .map(function (def) {
                return {
                    key: def.key,
                    title: def.title,
                    fields: schema[def.key]
                };
            });
    }

    function getSectionMeta(section) {
        const key = section.key || '';
        if (key === 'summary') {
            return { cardClass: 'card-success', icon: 'fas fa-chart-bar' };
        }
        if (key === 'lab_data') {
            return { cardClass: 'card-info', icon: 'fas fa-flask' };
        }
        if (key === 'operational_params') {
            return { cardClass: 'card-info', icon: 'fas fa-cogs' };
        }
        return { cardClass: 'card-info', icon: 'fas fa-sliders-h' };
    }

    function buildFieldLabelHtml(section, field, isRequired, isCalculated) {
        let labelHtml = '';
        if (section.key === 'summary' && field.group) {
            labelHtml = '<strong>' + escapeHtml(field.group) + '</strong> &middot; ' + escapeHtml(field.label || field.key);
        } else {
            labelHtml = escapeHtml(field.label || field.key);
        }

        if (field.unit && labelHtml.indexOf(field.unit) === -1) {
            labelHtml += ' <small class="text-muted">(' + escapeHtml(field.unit) + ')</small>';
        }
        if (isRequired && !isCalculated) {
            labelHtml += ' <span class="text-danger">*</span>';
        }
        if (isCalculated) {
            labelHtml += ' <span class="badge badge-info ml-1">Calculado</span>';
        }
        return labelHtml;
    }

    function renderDynamicSections(typeId) {
        const container = document.getElementById('dynamic-well-test-sections');
        if (!container) return;

        currentCalculatedFields = [];

        if (!typeId) {
            container.innerHTML =
                '<div class="alert alert-light border text-muted mb-3" role="status">' +
                '<i class="fas fa-info-circle mr-1 text-info" aria-hidden="true"></i> ' +
                'Seleccione un tipo de prueba para cargar los campos correspondientes.' +
                '</div>';
            return;
        }

        const selectedType = WELL_TEST_TYPES.find(function (t) {
            return String(t.id) === String(typeId);
        });

        const sections = selectedType ? normalizeSections(selectedType.fields_schema) : [];

        if (sections.length === 0) {
            container.innerHTML =
                '<div class="alert alert-warning mb-3" role="status">' +
                '<i class="fas fa-exclamation-triangle mr-1" aria-hidden="true"></i> ' +
                'El tipo de prueba seleccionado no tiene secciones configuradas.' +
                '</div>';
            return;
        }

        let html = '';

        sections.forEach(function (section) {
            const meta = getSectionMeta(section);
            const sectionTitle = section.label || section.title || section.name || section.key || 'Sección';
            const fields = Array.isArray(section.fields) ? section.fields : [];

            html += '<div class="card card-outline ' + meta.cardClass + '">';
            html += '  <div class="card-header">';
            html += '    <h3 class="card-title"><i class="' + meta.icon + ' mr-1" aria-hidden="true"></i> ' + escapeHtml(sectionTitle) + '</h3>';
            html += '  </div>';
            html += '  <div class="card-body">';
            html += '    <div class="row">';

            fields.forEach(function (field) {
                const key = field.key;
                if (!key) return;

                const isCalculated = field.mode === 'calculated';
                const precision = Number.isInteger(field.precision) ? field.precision : 2;
                const validation = parseFieldValidation(field);
                const inputId = 'dyn_field_' + key;
                const errorKey = 'values.' + key;
                const fieldErrors = VALIDATION_ERRORS[errorKey] || [];
                const hasError = fieldErrors.length > 0;

                const existingVal = Object.prototype.hasOwnProperty.call(stateValues, key) && stateValues[key] !== null
                    ? stateValues[key]
                    : '';

                if (isCalculated && field.formula) {
                    currentCalculatedFields.push({
                        key: key,
                        inputId: inputId,
                        formula: field.formula,
                        precision: precision
                    });
                }

                const colClass = section.key === 'summary' ? 'col-md-4 col-lg-3 mb-3' : 'col-md-4 col-lg-3 mb-3';
                const inputClasses = [
                    'form-control',
                    isCalculated ? 'bg-light font-weight-bold' : 'js-dynamic-manual',
                    hasError ? 'is-invalid' : ''
                ].filter(Boolean).join(' ');

                let attrs = 'type="' + escapeHtml(validation.type) + '"' +
                    (isCalculated ? '' : ' name="values[' + escapeHtml(key) + ']"') +
                    ' id="' + escapeHtml(inputId) + '"' +
                    ' data-field-key="' + escapeHtml(key) + '"' +
                    ' data-field-mode="' + (isCalculated ? 'calculated' : 'manual') + '"' +
                    ' class="' + inputClasses + '"' +
                    ' value="' + escapeHtml(existingVal) + '"';

                if (validation.type === 'number' && validation.step !== null) {
                    attrs += ' step="' + escapeHtml(validation.step) + '"';
                }
                if (validation.min !== null) {
                    attrs += ' min="' + escapeHtml(validation.min) + '"';
                }
                if (validation.max !== null) {
                    attrs += ' max="' + escapeHtml(validation.max) + '"';
                }
                if (validation.required && !isCalculated) {
                    attrs += ' required';
                }
                if (isCalculated) {
                    attrs += ' disabled';
                }

                html += '<div class="' + colClass + '">';
                html += '  <label for="' + escapeHtml(inputId) + '">' + buildFieldLabelHtml(section, field, validation.required, isCalculated) + '</label>';
                html += '  <input ' + attrs + '>';
                if (isCalculated) {
                    html += '  <input type="hidden" name="values[' + escapeHtml(key) + ']" id="' + escapeHtml(inputId) + '_hidden" value="' + escapeHtml(existingVal) + '">';
                }
                if (isCalculated && field.formula) {
                    html += '  <small class="form-text text-muted">Fórmula: <code>' + escapeHtml(field.formula) + '</code></small>';
                }
                if (hasError) {
                    html += '  <span class="invalid-feedback d-block">' + escapeHtml(fieldErrors[0]) + '</span>';
                }
                html += '</div>';
            });

            html += '    </div>';
            html += '  </div>';
            html += '</div>';
        });

        container.innerHTML = html;

        // Bind listeners on newly rendered manual inputs
        container.querySelectorAll('.js-dynamic-manual').forEach(function (input) {
            const onUpdate = function () {
                const key = input.getAttribute('data-field-key');
                stateValues[key] = input.value;
                recalculateAll();
            };
            input.addEventListener('input', onUpdate);
            input.addEventListener('change', onUpdate);
        });

        recalculateAll();
    }

    function recalculateAll() {
        if (currentCalculatedFields.length === 0) return;

        const container = document.getElementById('dynamic-well-test-sections');
        if (!container) return;

        const rawValues = Object.create(null);
        const numericCtx = Object.create(null);

        container.querySelectorAll('input[data-field-key]').forEach(function (input) {
            const key = input.getAttribute('data-field-key');
            const mode = input.getAttribute('data-field-mode');
            if (mode === 'manual') {
                const raw = input.value.trim();
                rawValues[key] = raw;
                const parsed = parseFloat(raw);
                numericCtx[key] = Number.isFinite(parsed) ? parsed : 0;
            }
        });

        // Two passes handle chained calculated dependencies regardless of field order
        for (let pass = 0; pass < 2; pass++) {
            currentCalculatedFields.forEach(function (calcField) {
                const input = document.getElementById(calcField.inputId);
                if (!input) return;
                const hiddenInput = document.getElementById(calcField.inputId + '_hidden');

                const compiled = parseFormula(calcField.formula);
                if (!compiled) return;

                const hasAnyInput = compiled.deps.length === 0 || compiled.deps.some(function (dep) {
                    return rawValues[dep] !== undefined && rawValues[dep] !== '';
                });

                if (!hasAnyInput) {
                    if (pass === 1) {
                        input.value = '';
                        if (hiddenInput) hiddenInput.value = '';
                        stateValues[calcField.key] = '';
                    }
                    rawValues[calcField.key] = '';
                    numericCtx[calcField.key] = 0;
                    return;
                }

                const result = evalAst(compiled.ast, numericCtx);
                if (Number.isFinite(result)) {
                    const formatted = result.toFixed(calcField.precision);
                    input.value = formatted;
                    if (hiddenInput) hiddenInput.value = formatted;
                    stateValues[calcField.key] = formatted;
                    rawValues[calcField.key] = formatted;
                    numericCtx[calcField.key] = parseFloat(formatted);
                } else {
                    input.value = '';
                    if (hiddenInput) hiddenInput.value = '';
                    stateValues[calcField.key] = '';
                    rawValues[calcField.key] = '';
                    numericCtx[calcField.key] = 0;
                }
            });
        }
    }

    // -------------------------------------------------------------------------
    // Project -> Contract/Client Autofill & Select2 Initialization
    // -------------------------------------------------------------------------
    function autofillFromProject(selectEl) {
        const contractNumberInput = document.getElementById('contract_number');
        const contractNumberHidden = document.getElementById('contract_number_hidden');
        const contractNameInput = document.getElementById('contract_name');
        const contractNameHidden = document.getElementById('contract_name_hidden');
        const clientNameInput = document.getElementById('client_name');
        const clientNameHidden = document.getElementById('client_name_hidden');

        if (!selectEl || !selectEl.value) {
            if (contractNumberInput) contractNumberInput.value = '';
            if (contractNumberHidden) contractNumberHidden.value = '';
            if (contractNameInput) contractNameInput.value = '';
            if (contractNameHidden) contractNameHidden.value = '';
            if (clientNameInput) clientNameInput.value = '';
            if (clientNameHidden) clientNameHidden.value = '';
            return;
        }

        const selectedOption = selectEl.options[selectEl.selectedIndex];
        if (!selectedOption) return;

        const contractNumber = selectedOption.getAttribute('data-contract-number') || '';
        const contractName = selectedOption.getAttribute('data-contract-name') || '';
        const clientName = selectedOption.getAttribute('data-client-name') || '';

        if (contractNumberInput) contractNumberInput.value = contractNumber;
        if (contractNumberHidden) contractNumberHidden.value = contractNumber;
        if (contractNameInput) contractNameInput.value = contractName;
        if (contractNameHidden) contractNameHidden.value = contractName;
        if (clientNameInput) clientNameInput.value = clientName;
        if (clientNameHidden) clientNameHidden.value = clientName;
    }

    // -------------------------------------------------------------------------
    // Test End Time Automatic Calculation (Hr. Inic. + T. Prueba -> Hr. Fin)
    // -------------------------------------------------------------------------
    function calculateEndTime() {
        const startInput = document.getElementById('test_start_time');
        const durationInput = document.getElementById('test_duration');
        const endInput = document.getElementById('test_end_time');
        const endHidden = document.getElementById('test_end_time_hidden');
        if (!startInput || !durationInput || !endInput) return;

        const startVal = startInput.value.trim();
        const durationVal = durationInput.value.trim();
        if (!startVal || !durationVal) {
            endInput.value = '';
            if (endHidden) endHidden.value = '';
            return;
        }

        const startMatch = startVal.match(/^(\d{1,2}):(\d{2})(?::\d{2})?$/);
        if (!startMatch) return;

        const startH = parseInt(startMatch[1], 10);
        const startM = parseInt(startMatch[2], 10);
        if (startH < 0 || startH > 23 || startM < 0 || startM > 59) return;

        let durationMinutes = null;
        const hhmmMatch = durationVal.match(/^(\d+):(\d{1,2})$/);
        if (hhmmMatch) {
            const durH = parseInt(hhmmMatch[1], 10);
            const durM = parseInt(hhmmMatch[2], 10);
            if (durM < 60) {
                durationMinutes = durH * 60 + durM;
            }
        } else if (/^\d+(?:[.,]\d+)?$/.test(durationVal)) {
            const hours = parseFloat(durationVal.replace(',', '.'));
            if (Number.isFinite(hours) && hours >= 0) {
                durationMinutes = Math.round(hours * 60);
            }
        }

        if (durationMinutes === null || durationMinutes < 0) return;

        const totalMinutes = (startH * 60 + startM + durationMinutes) % 1440;
        const endH = String(Math.floor(totalMinutes / 60)).padStart(2, '0');
        const endM = String(totalMinutes % 60).padStart(2, '0');
        const formatted = endH + ':' + endM;
        endInput.value = formatted;
        if (endHidden) endHidden.value = formatted;
    }

    function toggleMethodSpecificFields(typeId) {
        const selectedType = WELL_TEST_TYPES.find(function (t) {
            return String(t.id) === String(typeId);
        });
        const code = selectedType ? selectedType.code : null;

        const gasLiftWrapper = document.getElementById('gas_lift_orifice_wrapper');
        const gasLiftSelect = document.getElementById('gas_lift_orifice');
        if (gasLiftWrapper) {
            if (code === 'gas_lift') {
                gasLiftWrapper.style.display = '';
            } else {
                gasLiftWrapper.style.display = 'none';
                if (gasLiftSelect) {
                    gasLiftSelect.value = '';
                }
            }
        }

        const chokeWrapper = document.getElementById('choke_diameter_wrapper');
        const chokeSelect = document.getElementById('choke_diameter');
        if (chokeWrapper) {
            if (code === 'flujo_natural') {
                chokeWrapper.style.display = '';
            } else {
                chokeWrapper.style.display = 'none';
                if (chokeSelect) {
                    chokeSelect.value = '';
                }
            }
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        const $ = window.jQuery;
        const projectSelect = document.getElementById('project_id');
        const typeSelect = document.getElementById('well_test_type_id');
        const startTimeInput = document.getElementById('test_start_time');
        const durationInput = document.getElementById('test_duration');

        if ($ && projectSelect) {
            $(projectSelect).on('change', function () {
                autofillFromProject(projectSelect);
            });
        } else if (projectSelect) {
            projectSelect.addEventListener('change', function () {
                autofillFromProject(projectSelect);
            });
        }

        if (startTimeInput) {
            startTimeInput.addEventListener('input', calculateEndTime);
            startTimeInput.addEventListener('change', calculateEndTime);
        }
        if (durationInput) {
            durationInput.addEventListener('input', calculateEndTime);
            durationInput.addEventListener('change', calculateEndTime);
        }

        if (typeSelect) {
            typeSelect.addEventListener('change', function () {
                toggleMethodSpecificFields(typeSelect.value);
                renderDynamicSections(typeSelect.value);
            });

            toggleMethodSpecificFields(typeSelect.value);

            if (typeSelect.value) {
                renderDynamicSections(typeSelect.value);
            }
        }
    });
})();
</script>
