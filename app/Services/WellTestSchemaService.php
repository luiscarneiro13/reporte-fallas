<?php

namespace App\Services;

use App\Models\WellTestType;
use InvalidArgumentException;

class WellTestSchemaService
{
    private const SECTIONS = ['operational_params', 'lab_data', 'summary'];

    /**
     * Definición oficial de los 5 tipos de prueba a pozos (Formato REG-PP-07).
     *
     * @return array<int, array<string, mixed>>
     */
    public function defaultTypes(): array
    {
        $pumpingSchema = $this->pumpingSchema();

        return [
            [
                'code' => 'gas_lift',
                'name' => 'Gas lift',
                'is_active' => true,
                'fields_schema' => [
                    'operational_params' => [],
                    'lab_data' => [
                        [
                            'key' => 'h2o_form',
                            'label' => '% H2O (form.)',
                            'type' => 'number',
                            'mode' => 'calculated',
                            'formula' => 'bsw',
                            'precision' => 2,
                        ],
                    ],
                    'summary' => [
                        [
                            'key' => 'bbpd',
                            'group' => 'Q.PET',
                            'label' => 'BBPD',
                            'type' => 'number',
                            'mode' => 'manual',
                            'required' => true,
                            'min' => 0,
                            'precision' => 2,
                        ],
                        [
                            'key' => 'bsw',
                            'group' => '% H2O',
                            'label' => 'BSW',
                            'type' => 'number',
                            'mode' => 'manual',
                            'required' => true,
                            'min' => 0,
                            'max' => 100,
                            'precision' => 2,
                        ],
                        [
                            'key' => 'qh2o_bpd',
                            'group' => 'Q.H2O',
                            'label' => 'BPD',
                            'type' => 'number',
                            'mode' => 'calculated',
                            'formula' => 'bbpd * (bsw / 100)',
                            'precision' => 2,
                        ],
                        [
                            'key' => 'bnpd',
                            'group' => 'Q.PET',
                            'label' => 'BNPD',
                            'type' => 'number',
                            'mode' => 'calculated',
                            'formula' => 'bbpd - qh2o_bpd',
                            'precision' => 2,
                        ],
                        [
                            'key' => 'qgas_total',
                            'group' => 'Q.Gas/Total',
                            'label' => 'MPCPD',
                            'type' => 'number',
                            'mode' => 'manual',
                            'required' => true,
                            'min' => 0,
                            'precision' => 2,
                        ],
                        [
                            'key' => 'qgas_iny',
                            'group' => 'Q.Gas/Iny.',
                            'label' => 'MPCPD',
                            'type' => 'number',
                            'mode' => 'manual',
                            'required' => true,
                            'min' => 0,
                            'precision' => 2,
                        ],
                        [
                            'key' => 'qgas_form',
                            'group' => 'Q.Gas/Form.',
                            'label' => 'MPCGD',
                            'type' => 'number',
                            'mode' => 'calculated',
                            'formula' => 'qgas_total - qgas_iny',
                            'precision' => 2,
                        ],
                        [
                            'key' => 'rgp',
                            'group' => 'RGP',
                            'label' => 'PC/BN',
                            'type' => 'number',
                            'mode' => 'calculated',
                            'formula' => 'bnpd > 0 ? (qgas_form * 1000) / bnpd : 0',
                            'precision' => 2,
                        ],
                        [
                            'key' => 'temp_equip',
                            'group' => 'T.Equip.',
                            'label' => '°F',
                            'type' => 'number',
                            'mode' => 'manual',
                            'required' => false,
                            'precision' => 2,
                        ],
                        [
                            'key' => 'p_cab',
                            'group' => 'P.Cab.',
                            'label' => 'PSI',
                            'type' => 'number',
                            'mode' => 'manual',
                            'required' => false,
                            'min' => 0,
                            'precision' => 2,
                        ],
                        [
                            'key' => 'p_csg',
                            'group' => 'P.Csg.',
                            'label' => 'PSI',
                            'type' => 'number',
                            'mode' => 'manual',
                            'required' => false,
                            'min' => 0,
                            'precision' => 2,
                        ],
                        [
                            'key' => 'p_equip',
                            'group' => 'P.Equip.',
                            'label' => 'PSI',
                            'type' => 'number',
                            'mode' => 'manual',
                            'required' => false,
                            'min' => 0,
                            'precision' => 2,
                        ],
                        [
                            'key' => 'p_iny',
                            'group' => 'P. Iny.',
                            'label' => 'PSI',
                            'type' => 'number',
                            'mode' => 'manual',
                            'required' => false,
                            'min' => 0,
                            'precision' => 2,
                        ],
                    ],
                ],
            ],
            [
                'code' => 'bombeo_mecanico',
                'name' => 'Bombeo mecánico',
                'is_active' => true,
                'fields_schema' => $pumpingSchema,
            ],
            [
                'code' => 'bombeo_electro_sumergible',
                'name' => 'Bombeo electro sumergible',
                'is_active' => true,
                'fields_schema' => $pumpingSchema,
            ],
            [
                'code' => 'bombeo_cavidad_progresiva',
                'name' => 'Bombeo cavidad progresiva',
                'is_active' => true,
                'fields_schema' => $pumpingSchema,
            ],
            [
                'code' => 'flujo_natural',
                'name' => 'Flujo natural',
                'is_active' => true,
                'fields_schema' => [
                    'operational_params' => [],
                    'lab_data' => [
                        [
                            'key' => 'api_form',
                            'label' => '°API/60°F(form.)',
                            'type' => 'number',
                            'mode' => 'manual',
                            'required' => false,
                            'precision' => 2,
                        ],
                        [
                            'key' => 'h2o_form',
                            'label' => '% H2O (form.)',
                            'type' => 'number',
                            'mode' => 'calculated',
                            'formula' => 'bsw',
                            'precision' => 2,
                        ],
                    ],
                    'summary' => [
                        [
                            'key' => 'bbpd',
                            'group' => 'Q.PET',
                            'label' => 'BBPD',
                            'type' => 'number',
                            'mode' => 'manual',
                            'required' => true,
                            'min' => 0,
                            'precision' => 2,
                        ],
                        [
                            'key' => 'bsw',
                            'group' => '% H2O',
                            'label' => 'BSW',
                            'type' => 'number',
                            'mode' => 'manual',
                            'required' => true,
                            'min' => 0,
                            'max' => 100,
                            'precision' => 2,
                        ],
                        [
                            'key' => 'qh2o_bpd',
                            'group' => 'Q.H2O',
                            'label' => 'BPD',
                            'type' => 'number',
                            'mode' => 'calculated',
                            'formula' => 'bbpd * (bsw / 100)',
                            'precision' => 2,
                        ],
                        [
                            'key' => 'bnpd',
                            'group' => 'Q.PET',
                            'label' => 'BNPD',
                            'type' => 'number',
                            'mode' => 'calculated',
                            'formula' => 'bbpd - qh2o_bpd',
                            'precision' => 2,
                        ],
                        [
                            'key' => 'qgas_form',
                            'group' => 'Q.Gas/Form.',
                            'label' => 'MPCGD',
                            'type' => 'number',
                            'mode' => 'manual',
                            'required' => true,
                            'min' => 0,
                            'precision' => 2,
                        ],
                        [
                            'key' => 'rgp',
                            'group' => 'RGP',
                            'label' => 'PC/BN',
                            'type' => 'number',
                            'mode' => 'calculated',
                            'formula' => 'bnpd > 0 ? (qgas_form * 1000) / bnpd : 0',
                            'precision' => 2,
                        ],
                        [
                            'key' => 'temp_equip',
                            'group' => 'T.Equip.',
                            'label' => '°F',
                            'type' => 'number',
                            'mode' => 'manual',
                            'required' => false,
                            'precision' => 2,
                        ],
                        [
                            'key' => 'p_cab',
                            'group' => 'P.Cab.',
                            'label' => 'PSI',
                            'type' => 'number',
                            'mode' => 'manual',
                            'required' => false,
                            'min' => 0,
                            'precision' => 2,
                        ],
                        [
                            'key' => 'p_csg',
                            'group' => 'P.Csg.',
                            'label' => 'PSI',
                            'type' => 'number',
                            'mode' => 'manual',
                            'required' => false,
                            'min' => 0,
                            'precision' => 2,
                        ],
                        [
                            'key' => 'p_equip',
                            'group' => 'P.Equip.',
                            'label' => 'PSI',
                            'type' => 'number',
                            'mode' => 'manual',
                            'required' => false,
                            'min' => 0,
                            'precision' => 2,
                        ],
                    ],
                ],
            ],
        ];
    }

    /**
     * Genera las reglas de validación dinámicas para los campos manuales del tipo.
     *
     * @return array<string, array<int, string>>
     */
    public function buildValidationRules(WellTestType $type): array
    {
        $rules = [
            'values' => ['nullable', 'array'],
        ];

        foreach ($this->flattenFields($type->fields_schema ?? []) as $field) {
            if (($field['mode'] ?? 'manual') !== 'manual') {
                continue;
            }

            $key = $field['key'] ?? null;
            if (!$key) {
                continue;
            }

            $fieldRules = [];
            $fieldRules[] = !empty($field['required']) ? 'required' : 'nullable';

            if (($field['type'] ?? 'number') === 'number') {
                $fieldRules[] = 'numeric';
                if (array_key_exists('min', $field) && $field['min'] !== null) {
                    $fieldRules[] = 'min:' . $field['min'];
                }
                if (array_key_exists('max', $field) && $field['max'] !== null) {
                    $fieldRules[] = 'max:' . $field['max'];
                }
            } else {
                $fieldRules[] = 'string';
                $fieldRules[] = 'max:100';
            }

            $rules['values.' . $key] = $fieldRules;
        }

        return $rules;
    }

    /**
     * Normaliza los valores manuales y evalúa las fórmulas de los campos calculados en orden de dependencias.
     *
     * @param  array<string, mixed>  $rawValues
     * @return array<string, mixed>
     */
    public function evaluateAndNormalize(WellTestType $type, array $rawValues): array
    {
        $fields = $this->flattenFields($type->fields_schema ?? []);
        $normalized = [];
        $numericScope = [];
        $calculatedFields = [];

        // 1. Procesar campos manuales
        foreach ($fields as $field) {
            $key = $field['key'] ?? null;
            if (!$key) {
                continue;
            }

            if (($field['mode'] ?? 'manual') === 'calculated') {
                $calculatedFields[$key] = $field;
                continue;
            }

            $raw = $rawValues[$key] ?? null;
            $fieldType = $field['type'] ?? 'number';

            if ($fieldType === 'number') {
                if ($raw === '' || $raw === null) {
                    $normalized[$key] = null;
                    $numericScope[$key] = 0.0;
                } else {
                    $precision = (int) ($field['precision'] ?? 2);
                    $val = round((float) $raw, $precision);
                    $normalized[$key] = $val;
                    $numericScope[$key] = $val;
                }
            } else {
                $str = is_scalar($raw) ? trim((string) $raw) : '';
                $normalized[$key] = $str !== '' ? $str : null;
            }
        }

        // 2. Orden topológico de campos calculados según dependencias en fórmulas
        $orderedCalculated = $this->sortCalculatedByDependencies($calculatedFields);

        // 3. Evaluar cada fórmula con el parser seguro
        foreach ($orderedCalculated as $key => $field) {
            $formula = (string) ($field['formula'] ?? '');
            $precision = (int) ($field['precision'] ?? 2);

            $result = $formula !== '' ? $this->evaluateFormula($formula, $numericScope) : 0.0;
            $rounded = round($result, $precision);

            $normalized[$key] = $rounded;
            $numericScope[$key] = $rounded;
        }

        return $normalized;
    }

    /**
     * Extrae las columnas resumen persistidas en la tabla well_tests.
     *
     * @param  array<string, mixed>  $values
     * @return array<string, float|null>
     */
    public function extractSummaryColumns(array $values): array
    {
        return [
            'avg_qpet_bbpd' => isset($values['bbpd']) && is_numeric($values['bbpd']) ? round((float) $values['bbpd'], 2) : 0.0,
            'avg_qpet_bnpd' => isset($values['bnpd']) && is_numeric($values['bnpd']) ? round((float) $values['bnpd'], 2) : 0.0,
            'avg_h2o_bsw' => isset($values['bsw']) && is_numeric($values['bsw']) ? round((float) $values['bsw'], 2) : 0.0,
            'avg_qgas_form' => isset($values['qgas_form']) && is_numeric($values['qgas_form']) ? round((float) $values['qgas_form'], 2) : null,
            'avg_rgp' => isset($values['rgp']) && is_numeric($values['rgp']) ? round((float) $values['rgp'], 2) : null,
        ];
    }

    /**
     * Evalúa una expresión aritmética/condicional de forma segura sin eval().
     *
     * @param  array<string, float>  $variables
     */
    public function evaluateFormula(string $formula, array $variables): float
    {
        $tokens = $this->tokenize($formula);
        if (empty($tokens)) {
            return 0.0;
        }

        $pos = 0;
        $value = $this->parseTernary($tokens, $pos, $variables);

        if ($pos < count($tokens)) {
            throw new InvalidArgumentException("Token inesperado en fórmula: {$tokens[$pos]['value']}");
        }

        if (!is_finite($value)) {
            return 0.0;
        }

        return $value;
    }

    /**
     * @return array<string, array<int, array<string, mixed>>>
     */
    private function pumpingSchema(): array
    {
        return [
            'operational_params' => [
                [
                    'key' => 'speed',
                    'label' => 'VELOCIDAD (RPM,SPM)',
                    'type' => 'text',
                    'mode' => 'manual',
                    'required' => false,
                ],
                [
                    'key' => 'torque',
                    'label' => 'TORQUE (%, Lb/Ft)',
                    'type' => 'text',
                    'mode' => 'manual',
                    'required' => false,
                ],
                [
                    'key' => 'intensity',
                    'label' => 'INTENSIDAD (Amp.)',
                    'type' => 'text',
                    'mode' => 'manual',
                    'required' => false,
                ],
            ],
            'lab_data' => [
                [
                    'key' => 'api_form',
                    'label' => '°API/60°F(form.)',
                    'type' => 'number',
                    'mode' => 'manual',
                    'required' => false,
                    'precision' => 2,
                ],
                [
                    'key' => 'api_mix',
                    'label' => '°API/60°F(mezc.)',
                    'type' => 'number',
                    'mode' => 'manual',
                    'required' => false,
                    'precision' => 2,
                ],
                [
                    'key' => 'api_dil',
                    'label' => '°API/60°F(dil.)',
                    'type' => 'number',
                    'mode' => 'manual',
                    'required' => false,
                    'precision' => 2,
                ],
                [
                    'key' => 'h2o_form',
                    'label' => '% H2O (form.)',
                    'type' => 'number',
                    'mode' => 'calculated',
                    'formula' => 'bsw',
                    'precision' => 2,
                ],
                [
                    'key' => 'h2o_dil',
                    'label' => '% H2O (diluente)',
                    'type' => 'number',
                    'mode' => 'manual',
                    'required' => false,
                    'min' => 0,
                    'max' => 100,
                    'precision' => 2,
                ],
            ],
            'summary' => [
                [
                    'key' => 'bbpd',
                    'group' => 'Q.PET',
                    'label' => 'BBPD',
                    'type' => 'number',
                    'mode' => 'manual',
                    'required' => true,
                    'min' => 0,
                    'precision' => 2,
                ],
                [
                    'key' => 'bsw',
                    'group' => '% H2O',
                    'label' => 'BSW',
                    'type' => 'number',
                    'mode' => 'manual',
                    'required' => true,
                    'min' => 0,
                    'max' => 100,
                    'precision' => 2,
                ],
                [
                    'key' => 'qh2o_bpd',
                    'group' => 'Q.H2O',
                    'label' => 'BPD',
                    'type' => 'number',
                    'mode' => 'calculated',
                    'formula' => 'bbpd * (bsw / 100)',
                    'precision' => 2,
                ],
                [
                    'key' => 'diluente_bpd',
                    'group' => 'DILUENTE',
                    'label' => 'BPD',
                    'type' => 'number',
                    'mode' => 'manual',
                    'required' => true,
                    'min' => 0,
                    'precision' => 2,
                ],
                [
                    'key' => 'btpd',
                    'group' => 'Q.PET',
                    'label' => 'BTPD',
                    'type' => 'number',
                    'mode' => 'calculated',
                    'formula' => 'bbpd + diluente_bpd',
                    'precision' => 2,
                ],
                [
                    'key' => 'bnpd',
                    'group' => 'Q.PET',
                    'label' => 'BNPD',
                    'type' => 'number',
                    'mode' => 'calculated',
                    'formula' => 'bbpd - qh2o_bpd',
                    'precision' => 2,
                ],
                [
                    'key' => 'qgas_form',
                    'group' => 'Q.Gas/Form.',
                    'label' => 'MPCGD',
                    'type' => 'number',
                    'mode' => 'manual',
                    'required' => true,
                    'min' => 0,
                    'precision' => 2,
                ],
                [
                    'key' => 'rgp',
                    'group' => 'RGP',
                    'label' => 'PC/BN',
                    'type' => 'number',
                    'mode' => 'calculated',
                    'formula' => 'bnpd > 0 ? (qgas_form * 1000) / bnpd : 0',
                    'precision' => 2,
                ],
                [
                    'key' => 'temp_equip',
                    'group' => 'T.Equip.',
                    'label' => '°F',
                    'type' => 'number',
                    'mode' => 'manual',
                    'required' => false,
                    'precision' => 2,
                ],
                [
                    'key' => 'p_cab',
                    'group' => 'P.Cab.',
                    'label' => 'PSI',
                    'type' => 'number',
                    'mode' => 'manual',
                    'required' => false,
                    'min' => 0,
                    'precision' => 2,
                ],
                [
                    'key' => 'p_csg',
                    'group' => 'P.Csg.',
                    'label' => 'PSI',
                    'type' => 'number',
                    'mode' => 'manual',
                    'required' => false,
                    'min' => 0,
                    'precision' => 2,
                ],
                [
                    'key' => 'p_equip',
                    'group' => 'P.Equip.',
                    'label' => 'PSI',
                    'type' => 'number',
                    'mode' => 'manual',
                    'required' => false,
                    'min' => 0,
                    'precision' => 2,
                ],
            ],
        ];
    }

    /**
     * @param  array<string, mixed>  $schema
     * @return array<int, array<string, mixed>>
     */
    private function flattenFields(array $schema): array
    {
        $fields = [];
        foreach (self::SECTIONS as $section) {
            if (!empty($schema[$section]) && is_array($schema[$section])) {
                foreach ($schema[$section] as $field) {
                    if (is_array($field)) {
                        $fields[] = $field;
                    }
                }
            }
        }

        return $fields;
    }

    /**
     * @param  array<string, array<string, mixed>>  $calculatedFields
     * @return array<string, array<string, mixed>>
     */
    private function sortCalculatedByDependencies(array $calculatedFields): array
    {
        $ordered = [];
        $visited = [];
        $visiting = [];

        $visit = function (string $key) use (&$visit, &$ordered, &$visited, &$visiting, $calculatedFields): void {
            if (isset($visited[$key]) || isset($visiting[$key])) {
                return;
            }

            $visiting[$key] = true;
            $formula = (string) ($calculatedFields[$key]['formula'] ?? '');

            foreach ($this->extractIdentifiers($formula) as $dep) {
                if (isset($calculatedFields[$dep]) && $dep !== $key) {
                    $visit($dep);
                }
            }

            unset($visiting[$key]);
            $visited[$key] = true;
            $ordered[$key] = $calculatedFields[$key];
        };

        foreach (array_keys($calculatedFields) as $key) {
            $visit($key);
        }

        return $ordered;
    }

    /**
     * @return array<int, string>
     */
    private function extractIdentifiers(string $formula): array
    {
        if (preg_match_all('/[a-zA-Z_][a-zA-Z0-9_]*/', $formula, $matches)) {
            return array_values(array_unique($matches[0]));
        }

        return [];
    }

    /**
     * @return array<int, array{type: string, value: string}>
     */
    private function tokenize(string $formula): array
    {
        $tokens = [];
        $length = strlen($formula);
        $i = 0;

        while ($i < $length) {
            $ch = $formula[$i];

            if (ctype_space($ch)) {
                $i++;
                continue;
            }

            // Operadores de 2 caracteres
            if ($i + 1 < $length) {
                $two = substr($formula, $i, 2);
                if (in_array($two, ['>=', '<=', '==', '!='], true)) {
                    $tokens[] = ['type' => 'OP', 'value' => $two];
                    $i += 2;
                    continue;
                }
            }

            // Números (enteros o decimales)
            if (ctype_digit($ch) || ($ch === '.' && $i + 1 < $length && ctype_digit($formula[$i + 1]))) {
                $start = $i;
                $hasDot = false;
                while ($i < $length && (ctype_digit($formula[$i]) || ($formula[$i] === '.' && !$hasDot))) {
                    if ($formula[$i] === '.') {
                        $hasDot = true;
                    }
                    $i++;
                }
                $tokens[] = ['type' => 'NUM', 'value' => substr($formula, $start, $i - $start)];
                continue;
            }

            // Identificadores
            if (ctype_alpha($ch) || $ch === '_') {
                $start = $i;
                while ($i < $length && (ctype_alnum($formula[$i]) || $formula[$i] === '_')) {
                    $i++;
                }
                $tokens[] = ['type' => 'IDENT', 'value' => substr($formula, $start, $i - $start)];
                continue;
            }

            // Operadores y símbolos de 1 caracter
            if (in_array($ch, ['+', '-', '*', '/', '(', ')', '?', ':', '>', '<'], true)) {
                $tokens[] = ['type' => 'OP', 'value' => $ch];
                $i++;
                continue;
            }

            throw new InvalidArgumentException("Caracter no permitido en fórmula: {$ch}");
        }

        return $tokens;
    }

    /**
     * @param  array<int, array{type: string, value: string}>  $tokens
     * @param  array<string, float>  $variables
     */
    private function parseTernary(array $tokens, int &$pos, array $variables): float
    {
        $condition = $this->parseComparison($tokens, $pos, $variables);

        if ($this->matchOp($tokens, $pos, '?')) {
            $trueBranch = $this->parseTernary($tokens, $pos, $variables);

            if (!$this->matchOp($tokens, $pos, ':')) {
                throw new InvalidArgumentException('Se esperaba ":" en operador ternario.');
            }

            $falseBranch = $this->parseTernary($tokens, $pos, $variables);

            return abs($condition) > 1e-12 ? $trueBranch : $falseBranch;
        }

        return $condition;
    }

    /**
     * @param  array<int, array{type: string, value: string}>  $tokens
     * @param  array<string, float>  $variables
     */
    private function parseComparison(array $tokens, int &$pos, array $variables): float
    {
        $left = $this->parseAdditive($tokens, $pos, $variables);

        if ($pos < count($tokens) && $tokens[$pos]['type'] === 'OP') {
            $op = $tokens[$pos]['value'];
            if (in_array($op, ['>', '>=', '<', '<=', '==', '!='], true)) {
                $pos++;
                $right = $this->parseAdditive($tokens, $pos, $variables);

                return match ($op) {
                    '>' => $left > $right ? 1.0 : 0.0,
                    '>=' => $left >= $right ? 1.0 : 0.0,
                    '<' => $left < $right ? 1.0 : 0.0,
                    '<=' => $left <= $right ? 1.0 : 0.0,
                    '==' => abs($left - $right) < 1e-9 ? 1.0 : 0.0,
                    '!=' => abs($left - $right) >= 1e-9 ? 1.0 : 0.0,
                };
            }
        }

        return $left;
    }

    /**
     * @param  array<int, array{type: string, value: string}>  $tokens
     * @param  array<string, float>  $variables
     */
    private function parseAdditive(array $tokens, int &$pos, array $variables): float
    {
        $value = $this->parseMultiplicative($tokens, $pos, $variables);

        while ($pos < count($tokens) && $tokens[$pos]['type'] === 'OP' && in_array($tokens[$pos]['value'], ['+', '-'], true)) {
            $op = $tokens[$pos]['value'];
            $pos++;
            $right = $this->parseMultiplicative($tokens, $pos, $variables);
            $value = $op === '+' ? $value + $right : $value - $right;
        }

        return $value;
    }

    /**
     * @param  array<int, array{type: string, value: string}>  $tokens
     * @param  array<string, float>  $variables
     */
    private function parseMultiplicative(array $tokens, int &$pos, array $variables): float
    {
        $value = $this->parseUnary($tokens, $pos, $variables);

        while ($pos < count($tokens) && $tokens[$pos]['type'] === 'OP' && in_array($tokens[$pos]['value'], ['*', '/'], true)) {
            $op = $tokens[$pos]['value'];
            $pos++;
            $right = $this->parseUnary($tokens, $pos, $variables);

            if ($op === '*') {
                $value *= $right;
            } else {
                $value = abs($right) < 1e-12 ? 0.0 : $value / $right;
            }
        }

        return $value;
    }

    /**
     * @param  array<int, array{type: string, value: string}>  $tokens
     * @param  array<string, float>  $variables
     */
    private function parseUnary(array $tokens, int &$pos, array $variables): float
    {
        if ($this->matchOp($tokens, $pos, '+')) {
            return $this->parseUnary($tokens, $pos, $variables);
        }

        if ($this->matchOp($tokens, $pos, '-')) {
            return -$this->parseUnary($tokens, $pos, $variables);
        }

        return $this->parsePrimary($tokens, $pos, $variables);
    }

    /**
     * @param  array<int, array{type: string, value: string}>  $tokens
     * @param  array<string, float>  $variables
     */
    private function parsePrimary(array $tokens, int &$pos, array $variables): float
    {
        if ($pos >= count($tokens)) {
            throw new InvalidArgumentException('Fin inesperado de la fórmula.');
        }

        $token = $tokens[$pos];

        if ($token['type'] === 'NUM') {
            $pos++;
            return (float) $token['value'];
        }

        if ($token['type'] === 'IDENT') {
            $pos++;
            return (float) ($variables[$token['value']] ?? 0.0);
        }

        if ($token['type'] === 'OP' && $token['value'] === '(') {
            $pos++;
            $value = $this->parseTernary($tokens, $pos, $variables);
            if (!$this->matchOp($tokens, $pos, ')')) {
                throw new InvalidArgumentException('Se esperaba ")" en la fórmula.');
            }
            return $value;
        }

        throw new InvalidArgumentException("Token inesperado en fórmula: {$token['value']}");
    }

    /**
     * @param  array<int, array{type: string, value: string}>  $tokens
     */
    private function matchOp(array $tokens, int &$pos, string $op): bool
    {
        if ($pos < count($tokens) && $tokens[$pos]['type'] === 'OP' && $tokens[$pos]['value'] === $op) {
            $pos++;
            return true;
        }

        return false;
    }
}
