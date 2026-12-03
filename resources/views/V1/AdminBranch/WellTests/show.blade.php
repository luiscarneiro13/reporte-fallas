@extends('adminlte::page')

@section('title', 'Detalle Prueba a Pozo')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap">
        <h1 class="m-0 text-dark">
            <i class="fas fa-oil-can mr-2 text-primary" aria-hidden="true"></i>
            Prueba a Pozo {{ $wellTest->well_name ? '— ' . $wellTest->well_name : '' }}
            <small class="badge badge-secondary ml-2">REG-PP-07</small>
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

    {{-- Bloque 1: Información General (REG-PP-07) --}}
    <div class="card card-outline card-primary">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-file-alt mr-1" aria-hidden="true"></i> 1. Información General (REG-PP-07)</h3>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-3 mb-2">
                    <small class="text-muted d-block">N° Reporte</small>
                    <strong>{{ $wellTest->report_number ?? '—' }}</strong>
                </div>
                <div class="col-md-3 mb-2">
                    <small class="text-muted d-block">Fecha</small>
                    <strong>{{ optional($wellTest->test_date)->format('d/m/Y') ?? '—' }}</strong>
                </div>
                <div class="col-md-3 mb-2">
                    <small class="text-muted d-block">Nombre del Contrato</small>
                    <strong>{{ $wellTest->contract_name ?? '—' }}</strong>
                </div>
                <div class="col-md-3 mb-2">
                    <small class="text-muted d-block">N° Contrato</small>
                    <strong>{{ $wellTest->contract_number ?? '—' }}</strong>
                </div>
                <div class="col-md-3 mb-2">
                    <small class="text-muted d-block">Cliente</small>
                    <strong>{{ $wellTest->client_name ?? '—' }}</strong>
                </div>
                <div class="col-md-3 mb-2">
                    <small class="text-muted d-block">Campo</small>
                    <strong>{{ $wellTest->field_name ?? '—' }}</strong>
                </div>
                <div class="col-md-3 mb-2">
                    <small class="text-muted d-block">Pozo</small>
                    <strong>{{ $wellTest->well_name ?? '—' }}</strong>
                </div>
                <div class="col-md-3 mb-2">
                    <small class="text-muted d-block">Yacimiento</small>
                    <strong>{{ $wellTest->reservoir ?? '—' }}</strong>
                </div>
                <div class="col-md-3 mb-2">
                    <small class="text-muted d-block">Arena</small>
                    <strong>{{ $wellTest->sand ?? '—' }}</strong>
                </div>
                <div class="col-md-3 mb-2">
                    <small class="text-muted d-block">Estación dest.</small>
                    <strong>{{ $wellTest->destination_station ?? '—' }}</strong>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        {{-- Bloque 2: Condiciones Iniciales --}}
        <div class="col-md-6">
            <div class="card card-outline card-info">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-tachometer-alt mr-1" aria-hidden="true"></i> 2. Condiciones Iniciales</h3>
                </div>
                <div class="card-body p-0">
                    <table class="table table-sm table-striped mb-0">
                        <tbody>
                            <tr>
                                <th>P. Cabezal (PSI)</th>
                                <td class="text-right">{{ data_get($wellTest, 'operational_details.initial_conditions.head_pressure') ?? '—' }}</td>
                            </tr>
                            <tr>
                                <th>P. Casing (PSI)</th>
                                <td class="text-right">{{ data_get($wellTest, 'operational_details.initial_conditions.casing_pressure') ?? '—' }}</td>
                            </tr>
                            <tr>
                                <th>P. Línea (PSI)</th>
                                <td class="text-right">{{ data_get($wellTest, 'operational_details.initial_conditions.line_pressure') ?? '—' }}</td>
                            </tr>
                            <tr>
                                <th>P. Lín. Prod. (PSI)</th>
                                <td class="text-right">{{ data_get($wellTest, 'operational_details.initial_conditions.prod_line_pressure') ?? '—' }}</td>
                            </tr>
                            <tr>
                                <th>T. Lín. Prod. (°F)</th>
                                <td class="text-right">{{ data_get($wellTest, 'operational_details.initial_conditions.prod_line_temp') ?? '—' }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Bloque 3: Parámetros Operacionales de Pozo --}}
        <div class="col-md-6">
            <div class="card card-outline card-info">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-cogs mr-1" aria-hidden="true"></i> 3. Parámetros Operacionales de Pozo</h3>
                </div>
                <div class="card-body p-0">
                    <table class="table table-sm table-striped mb-0">
                        <tbody>
                            <tr>
                                <th>Método</th>
                                <td class="text-right">{{ $wellTest->method ?? '—' }}</td>
                            </tr>
                            <tr>
                                <th>Velocidad (RPM, SPM)</th>
                                <td class="text-right">{{ data_get($wellTest, 'operational_details.operational_params.speed') ?? '—' }}</td>
                            </tr>
                            <tr>
                                <th>Torque (%, Lb/Ft)</th>
                                <td class="text-right">{{ data_get($wellTest, 'operational_details.operational_params.torque') ?? '—' }}</td>
                            </tr>
                            <tr>
                                <th>Intensidad (Amp.)</th>
                                <td class="text-right">{{ data_get($wellTest, 'operational_details.operational_params.intensity') ?? '—' }}</td>
                            </tr>
                            <tr>
                                <th>Corriente (Volt.)</th>
                                <td class="text-right">{{ data_get($wellTest, 'operational_details.operational_params.voltage') ?? '—' }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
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
                                <td class="text-right">{{ data_get($wellTest, 'operational_details.test_hours.start_time') ?? '—' }}</td>
                            </tr>
                            <tr>
                                <th>Hr. Fin</th>
                                <td class="text-right">{{ data_get($wellTest, 'operational_details.test_hours.end_time') ?? '—' }}</td>
                            </tr>
                            <tr>
                                <th>T. Estab.</th>
                                <td class="text-right">{{ data_get($wellTest, 'operational_details.test_hours.stabilization_time') ?? '—' }}</td>
                            </tr>
                            <tr>
                                <th>T. Prueba</th>
                                <td class="text-right">{{ data_get($wellTest, 'operational_details.test_hours.test_duration') ?? '—' }}</td>
                            </tr>
                            <tr>
                                <th>Rel. Dil.</th>
                                <td class="text-right">{{ data_get($wellTest, 'operational_details.test_hours.dilution_ratio') ?? '—' }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Bloque 5: Datos Laboratorio --}}
        <div class="col-md-6">
            <div class="card card-outline card-info">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-flask mr-1" aria-hidden="true"></i> 5. Datos Laboratorio</h3>
                </div>
                <div class="card-body p-0">
                    <table class="table table-sm table-striped mb-0">
                        <tbody>
                            <tr>
                                <th>°API/60°F (form.)</th>
                                <td class="text-right">{{ data_get($wellTest, 'operational_details.lab_data.api_form') ?? '—' }}</td>
                            </tr>
                            <tr>
                                <th>°API/60°F (mezc.)</th>
                                <td class="text-right">{{ data_get($wellTest, 'operational_details.lab_data.api_mix') ?? '—' }}</td>
                            </tr>
                            <tr>
                                <th>°API/60°F (dil.)</th>
                                <td class="text-right">{{ data_get($wellTest, 'operational_details.lab_data.api_dil') ?? '—' }}</td>
                            </tr>
                            <tr>
                                <th>% H2O (form.)</th>
                                <td class="text-right">{{ data_get($wellTest, 'operational_details.lab_data.h2o_form') ?? '—' }}</td>
                            </tr>
                            <tr>
                                <th>% H2O (diluente)</th>
                                <td class="text-right">{{ data_get($wellTest, 'operational_details.lab_data.h2o_dil') ?? '—' }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- Bloque 6: Resumen de la Prueba — Resultados @ Cond. Estand. --}}
    <div class="card card-outline card-success">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-chart-bar mr-1" aria-hidden="true"></i> 6. Resumen de la Prueba — Resultados @ Cond. Estand.</h3>
        </div>
        <div class="card-body">
            <div class="row text-center mb-3">
                <div class="col-md-4 col-lg mb-2">
                    <div class="info-box bg-light mb-0">
                        <div class="info-box-content">
                            <span class="info-box-text text-muted">Q.PET BTPD</span>
                            <span class="info-box-number">{{ $wellTest->avg_qpet_btpd !== null ? number_format((float) $wellTest->avg_qpet_btpd, 2) : '—' }}</span>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 col-lg mb-2">
                    <div class="info-box bg-light mb-0">
                        <div class="info-box-content">
                            <span class="info-box-text text-muted">Q.PET BNPD</span>
                            <span class="info-box-number">{{ $wellTest->avg_qpet_bnpd !== null ? number_format((float) $wellTest->avg_qpet_bnpd, 2) : '—' }}</span>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 col-lg mb-2">
                    <div class="info-box bg-light mb-0">
                        <div class="info-box-content">
                            <span class="info-box-text text-muted">% H2O BSW</span>
                            <span class="info-box-number">{{ $wellTest->avg_h2o_bsw !== null ? number_format((float) $wellTest->avg_h2o_bsw, 2) : '—' }}</span>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg mb-2">
                    <div class="info-box bg-light mb-0">
                        <div class="info-box-content">
                            <span class="info-box-text text-muted">Q.Gas/Total (MPCPD)</span>
                            <span class="info-box-number">{{ $wellTest->avg_qgas_total !== null ? number_format((float) $wellTest->avg_qgas_total, 2) : '—' }}</span>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg mb-2">
                    <div class="info-box bg-light mb-0">
                        <div class="info-box-content">
                            <span class="info-box-text text-muted">RGP (PC/BN)</span>
                            <span class="info-box-number">{{ $wellTest->avg_rgp !== null ? number_format((float) $wellTest->avg_rgp, 2) : '—' }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-sm table-bordered mb-0">
                    <thead class="thead-light">
                        <tr>
                            <th>Q.PET ACUM</th>
                            <th>Q.PET BBPD</th>
                            <th>Q.H2O BPD</th>
                            <th>DILUENTE BPD</th>
                            <th>Q.Gas/Iny. (MPCPD)</th>
                            <th>Q.Gas/Form. (MPCPD)</th>
                            <th>T.Equip. (°F)</th>
                            <th>P.Cab. (PSI)</th>
                            <th>P.Csg. (PSI)</th>
                            <th>P.Equip. (PSI)</th>
                            <th>P. Iny. (PSI)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>{{ data_get($wellTest, 'averages_extra.qpet_acum') ?? '—' }}</td>
                            <td>{{ data_get($wellTest, 'averages_extra.qpet_bbpd') ?? '—' }}</td>
                            <td>{{ data_get($wellTest, 'averages_extra.qh2o_bpd') ?? '—' }}</td>
                            <td>{{ data_get($wellTest, 'averages_extra.diluente_bpd') ?? '—' }}</td>
                            <td>{{ data_get($wellTest, 'averages_extra.qgas_iny') ?? '—' }}</td>
                            <td>{{ data_get($wellTest, 'averages_extra.qgas_form') ?? '—' }}</td>
                            <td>{{ data_get($wellTest, 'averages_extra.temp_equip') ?? '—' }}</td>
                            <td>{{ data_get($wellTest, 'averages_extra.p_cab') ?? '—' }}</td>
                            <td>{{ data_get($wellTest, 'averages_extra.p_csg') ?? '—' }}</td>
                            <td>{{ data_get($wellTest, 'averages_extra.p_equip') ?? '—' }}</td>
                            <td>{{ data_get($wellTest, 'averages_extra.p_iny') ?? '—' }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Bloque 7: Observaciones --}}
    <div class="card card-outline card-secondary">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-comment-alt mr-1" aria-hidden="true"></i> 7. Observaciones</h3>
        </div>
        <div class="card-body">
            <div>
                <small class="text-muted d-block">Observaciones</small>
                <p class="mb-0 border rounded p-2 bg-light">{{ $wellTest->observations ?: 'Sin observaciones registradas.' }}</p>
            </div>
        </div>
    </div>
@stop
