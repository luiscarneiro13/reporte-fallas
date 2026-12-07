@extends('adminlte::page')

@section('title', 'Detalle Prueba a Pozo')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap">
        <h1 class="m-0 text-dark">
            <i class="fas fa-oil-can mr-2 text-primary" aria-hidden="true"></i>
            Prueba a Pozo {{ $wellTest->well_name ? '— ' . $wellTest->well_name : '' }}
            <small class="badge badge-secondary ml-2">REG-PP-07</small>
            @if ($wellTest->type?->name)
                <small class="badge badge-primary ml-1">{{ $wellTest->type->name }}</small>
            @endif
        </h1>
        <div class="mt-2 mt-sm-0">
            <a href="{{ route('admin.sucursal.well-tests.index') }}" class="btn btn-default btn-sm mr-1">
                <i class="fas fa-arrow-left mr-1" aria-hidden="true"></i> Volver
            </a>
            @can('Prueba Pozos Editar')
                <a href="{{ route('admin.sucursal.well-tests.edit', $wellTest) }}" class="btn btn-warning btn-sm mr-1">
                    <i class="fas fa-edit mr-1" aria-hidden="true"></i> Editar
                </a>
            @endcan
            @can('Prueba Pozos Eliminar')
                <form
                    class="formEliminar d-inline"
                    action="{{ route('admin.sucursal.well-tests.destroy', $wellTest) }}"
                    method="POST"
                >
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm">
                        <i class="fas fa-trash mr-1" aria-hidden="true"></i> Eliminar
                    </button>
                </form>
            @endcan
        </div>
    </div>
@stop

@section('content')
    <x-alert />

    @php
        $initialConditions = is_array($wellTest->initial_conditions) ? $wellTest->initial_conditions : [];
        $testHours = is_array($wellTest->test_hours) ? $wellTest->test_hours : [];
        $dynamicValues = is_array($wellTest->dynamic_values) ? $wellTest->dynamic_values : [];

        $rawSchema = data_get($wellTest, 'type.fields_schema', []);
        $schemaSections = [];
        if (is_array($rawSchema)) {
            if (is_array($rawSchema['sections'] ?? null)) {
                $schemaSections = array_values(array_filter(
                    $rawSchema['sections'],
                    fn ($section) => is_array($section['fields'] ?? null) && count($section['fields']) > 0
                ));
            } else {
                $sectionTitles = [
                    'operational_params' => 'Parámetros Operacionales de Pozo',
                    'lab_data' => 'Datos Laboratorio',
                    'summary' => 'Datos de la Prueba — Promedios @ Cond. Estand.',
                ];
                foreach ($sectionTitles as $sectionKey => $sectionTitle) {
                    if (is_array($rawSchema[$sectionKey] ?? null) && count($rawSchema[$sectionKey]) > 0) {
                        $schemaSections[] = [
                            'key' => $sectionKey,
                            'title' => $sectionTitle,
                            'fields' => $rawSchema[$sectionKey],
                        ];
                    }
                }
            }
        }
    @endphp

    {{-- Bloque 1: Información General --}}
    <div class="card card-outline card-primary">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-file-alt mr-1" aria-hidden="true"></i> 1. Información General</h3>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-3 mb-2">
                    <small class="text-muted d-block">Tipo de Prueba</small>
                    @if ($wellTest->type?->name)
                        <span class="badge badge-primary">{{ $wellTest->type->name }}</span>
                    @else
                        <strong>{{ $wellTest->method ?? '—' }}</strong>
                    @endif
                </div>
                @if (!empty($wellTest->gas_lift_orifice))
                    <div class="col-md-3 mb-2">
                        <small class="text-muted d-block">Orificio de Gaslift</small>
                        <strong>{{ $wellTest->gas_lift_orifice }}{{ $wellTest->gas_lift_orifice !== 'LIBRE' ? ' (pulgadas)' : '' }}</strong>
                    </div>
                @endif
                @if (!empty($wellTest->choke_diameter))
                    <div class="col-md-3 mb-2">
                        <small class="text-muted d-block">Diámetro de Choke</small>
                        <strong>{{ $wellTest->choke_diameter }}{{ $wellTest->choke_diameter !== 'LIBRE' ? ' (pulgadas)' : '' }}</strong>
                    </div>
                @endif
                <div class="col-md-3 mb-2">
                    <small class="text-muted d-block">N° Reporte</small>
                    <strong>{{ $wellTest->report_number ?? '—' }}</strong>
                </div>
                <div class="col-md-3 mb-2">
                    <small class="text-muted d-block">Fecha</small>
                    <strong>{{ optional($wellTest->test_date)->format('d/m/Y') ?? '—' }}</strong>
                </div>
                <div class="col-md-3 mb-2">
                    <small class="text-muted d-block">N° Contrato</small>
                    <strong>{{ $wellTest->contract_number ?? '—' }}</strong>
                </div>
                <div class="col-md-3 mb-2">
                    <small class="text-muted d-block">Nombre del Contrato</small>
                    <strong>{{ $wellTest->contract_name ?? '—' }}</strong>
                </div>
                <div class="col-md-3 mb-2">
                    <small class="text-muted d-block">Cliente</small>
                    <strong>{{ $wellTest->client_name ?? '—' }}</strong>
                </div>
                @if ($wellTest->project)
                    <div class="col-md-3 mb-2">
                        <small class="text-muted d-block">Proyecto Asociado</small>
                        <strong>{{ $wellTest->project->name }}</strong>
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Bloque 2: Información del Pozo --}}
    <div class="card card-outline card-primary">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-oil-can mr-1" aria-hidden="true"></i> 2. Información del Pozo</h3>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-4 mb-2">
                    <small class="text-muted d-block">Pozo</small>
                    <strong>{{ $wellTest->well_name ?? '—' }}</strong>
                </div>
                <div class="col-md-4 mb-2">
                    <small class="text-muted d-block">Campo</small>
                    <strong>{{ $wellTest->field_name ?? '—' }}</strong>
                </div>
                <div class="col-md-4 mb-2">
                    <small class="text-muted d-block">Yacimiento</small>
                    <strong>{{ $wellTest->reservoir ?? '—' }}</strong>
                </div>
                <div class="col-md-6 mb-2">
                    <small class="text-muted d-block">Arena</small>
                    <strong>{{ $wellTest->sand ?? '—' }}</strong>
                </div>
                <div class="col-md-6 mb-2">
                    <small class="text-muted d-block">Estación de descarga</small>
                    <strong>{{ $wellTest->destination_station ?? '—' }}</strong>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        {{-- Bloque 3: Condiciones Iniciales --}}
        <div class="col-md-6">
            <div class="card card-outline card-info">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-tachometer-alt mr-1" aria-hidden="true"></i> 3. Condiciones Iniciales</h3>
                </div>
                <div class="card-body p-0">
                    <table class="table table-sm table-striped mb-0">
                        <tbody>
                            <tr>
                                <th>P. Cabezal (PSI)</th>
                                <td class="text-right">{{ data_get($initialConditions, 'head_pressure') ?? '—' }}</td>
                            </tr>
                            <tr>
                                <th>P. Casing (PSI)</th>
                                <td class="text-right">{{ data_get($initialConditions, 'casing_pressure') ?? '—' }}</td>
                            </tr>
                            <tr>
                                <th>P. Línea (PSI)</th>
                                <td class="text-right">{{ data_get($initialConditions, 'line_pressure') ?? '—' }}</td>
                            </tr>
                            <tr>
                                <th>P. Lín. Prod. (PSI)</th>
                                <td class="text-right">{{ data_get($initialConditions, 'prod_line_pressure') ?? '—' }}</td>
                            </tr>
                            <tr>
                                <th>T. Lín. Prod. (°F)</th>
                                <td class="text-right">{{ data_get($initialConditions, 'prod_line_temp') ?? '—' }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Bloque 4: Horas de la Prueba --}}
        <div class="col-md-6">
            <div class="card card-outline card-info">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-clock mr-1" aria-hidden="true"></i> 4. Horas de la Prueba</h3>
                </div>
                <div class="card-body p-0">
                    <table class="table table-sm table-striped mb-0">
                        <tbody>
                            <tr>
                                <th>Hr. Inic.</th>
                                <td class="text-right">{{ data_get($testHours, 'start_time') ?? '—' }}</td>
                            </tr>
                            <tr>
                                <th>Hr. Fin</th>
                                <td class="text-right">{{ data_get($testHours, 'end_time') ?? '—' }}</td>
                            </tr>
                            <tr>
                                <th>T. Estab.</th>
                                <td class="text-right">{{ data_get($testHours, 'stabilization_time') ?? '—' }}</td>
                            </tr>
                            <tr>
                                <th>T. Prueba</th>
                                <td class="text-right">{{ data_get($testHours, 'test_duration') ?? '—' }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- Secciones Dinámicas según Tipo de Prueba --}}
    @forelse ($schemaSections as $section)
        @php
            $sectionKey = $section['key'] ?? '';
            $sectionTitle = $section['label'] ?? $section['title'] ?? $section['name'] ?? $sectionKey;
            $sectionFields = is_array($section['fields'] ?? null) ? $section['fields'] : [];
            $isSummary = $sectionKey === 'summary';
            $cardClass = $isSummary ? 'card-success' : 'card-info';
            $iconClass = match ($sectionKey) {
                'summary' => 'fas fa-chart-bar',
                'lab_data' => 'fas fa-flask',
                'operational_params' => 'fas fa-cogs',
                default => 'fas fa-sliders-h',
            };
        @endphp

        <div class="card card-outline {{ $cardClass }}">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="{{ $iconClass }} mr-1" aria-hidden="true"></i> {{ $sectionTitle }}
                </h3>
            </div>
            <div class="card-body">
                @if ($isSummary)
                    <div class="row">
                        @foreach ($sectionFields as $field)
                            @php
                                $fieldKey = $field['key'] ?? null;
                                $rawValue = $fieldKey !== null ? data_get($dynamicValues, $fieldKey) : null;
                                $isCalculated = ($field['mode'] ?? 'manual') === 'calculated';
                                $precision = isset($field['precision']) && is_numeric($field['precision']) ? (int) $field['precision'] : 2;
                                $hasValue = $rawValue !== null && $rawValue !== '';
                                $displayValue = $hasValue
                                    ? (is_numeric($rawValue) ? number_format((float) $rawValue, $precision) : $rawValue)
                                    : '—';
                            @endphp
                            <div class="col-sm-6 col-md-4 col-lg-3 mb-3">
                                <div class="info-box bg-light mb-0 h-100">
                                    <div class="info-box-content">
                                        <span class="info-box-text text-muted" style="white-space: normal;">
                                            @if (!empty($field['group']))
                                                <strong class="text-dark">{{ $field['group'] }}</strong> &middot;
                                            @endif
                                            {{ $field['label'] ?? $fieldKey }}
                                            @if (!empty($field['unit']) && !str_contains((string) ($field['label'] ?? ''), (string) $field['unit']))
                                                ({{ $field['unit'] }})
                                            @endif
                                            @if ($isCalculated)
                                                <span class="badge badge-info ml-1">Calculado</span>
                                            @endif
                                        </span>
                                        <span class="info-box-number">{{ $displayValue }}</span>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table table-sm table-striped mb-0">
                            <tbody>
                                @foreach ($sectionFields as $field)
                                    @php
                                        $fieldKey = $field['key'] ?? null;
                                        $rawValue = $fieldKey !== null ? data_get($dynamicValues, $fieldKey) : null;
                                        $isCalculated = ($field['mode'] ?? 'manual') === 'calculated';
                                        $precision = isset($field['precision']) && is_numeric($field['precision']) ? (int) $field['precision'] : 2;
                                        $hasValue = $rawValue !== null && $rawValue !== '';
                                        $displayValue = $hasValue
                                            ? (is_numeric($rawValue) ? number_format((float) $rawValue, $precision) : $rawValue)
                                            : '—';
                                    @endphp
                                    <tr>
                                        <th>
                                            {{ $field['label'] ?? $fieldKey }}
                                            @if (!empty($field['unit']) && !str_contains((string) ($field['label'] ?? ''), (string) $field['unit']))
                                                <small class="text-muted">({{ $field['unit'] }})</small>
                                            @endif
                                            @if ($isCalculated)
                                                <span class="badge badge-info ml-1">Calculado</span>
                                            @endif
                                        </th>
                                        <td class="text-right {{ $isCalculated ? 'font-weight-bold' : '' }}">
                                            {{ $displayValue }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    @empty
        <div class="alert alert-light border text-muted">
            <i class="fas fa-info-circle mr-1" aria-hidden="true"></i>
            Esta prueba no tiene un esquema dinámico de campos asociado.
        </div>
    @endforelse

    {{-- Observaciones --}}
    <div class="card card-outline card-secondary">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-comment-alt mr-1" aria-hidden="true"></i> Observaciones</h3>
        </div>
        <div class="card-body">
            <div>
                <small class="text-muted d-block">Observaciones</small>
                <p class="mb-0 border rounded p-2 bg-light">{{ $wellTest->observations ?: 'Sin observaciones registradas.' }}</p>
            </div>
        </div>
    </div>
@stop
