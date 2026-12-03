@extends('adminlte::page')

@section('title', 'Prueba a Pozos')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap">
        <h1 class="m-0 text-dark">
            <i class="fas fa-oil-can mr-2 text-primary" aria-hidden="true"></i>Prueba a Pozos
        </h1>
        <span class="badge badge-secondary mt-2 mt-sm-0">Formato REG-PP-07</span>
    </div>
@stop

@section('content')
    <x-alert />

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <button type="button" class="close" data-dismiss="alert" aria-label="Cerrar">
                <span aria-hidden="true">&times;</span>
            </button>
            <i class="fas fa-check-circle mr-1" aria-hidden="true"></i> {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <button type="button" class="close" data-dismiss="alert" aria-label="Cerrar">
                <span aria-hidden="true">&times;</span>
            </button>
            <i class="fas fa-exclamation-triangle mr-1" aria-hidden="true"></i> {{ session('error') }}
        </div>
    @endif

    <div class="card card-outline card-primary">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-filter mr-1" aria-hidden="true"></i> Filtros de búsqueda</h3>
            <div class="card-tools">
                <button type="button" class="btn btn-tool" data-card-widget="collapse" aria-label="Colapsar filtros">
                    <i class="fas fa-minus" aria-hidden="true"></i>
                </button>
            </div>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('admin.sucursal.well-tests.index') }}">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="query">Búsqueda</label>
                        <input
                            type="text"
                            name="query"
                            id="query"
                            class="form-control"
                            value="{{ request('query') }}"
                            placeholder="Buscar por pozo, campo, cliente, nombre o N° contrato..."
                        >
                    </div>
                    <div class="col-md-3 mb-3">
                        <label for="from">Fecha desde</label>
                        <input
                            type="date"
                            name="from"
                            id="from"
                            class="form-control"
                            value="{{ request('from') }}"
                        >
                    </div>
                    <div class="col-md-3 mb-3">
                        <label for="to">Fecha hasta</label>
                        <input
                            type="date"
                            name="to"
                            id="to"
                            class="form-control"
                            value="{{ request('to') }}"
                        >
                    </div>
                </div>
                <div class="d-flex flex-wrap justify-content-between align-items-center">
                    <div class="mb-2 mb-md-0">
                        <button type="submit" class="btn btn-primary btn-sm mr-1">
                            <i class="fas fa-search mr-1" aria-hidden="true"></i> Filtrar
                        </button>
                        <a href="{{ route('admin.sucursal.well-tests.index') }}" class="btn btn-default btn-sm mr-1">
                            <i class="fas fa-eraser mr-1" aria-hidden="true"></i> Limpiar
                        </a>
                        <a href="{{ route('well-tests.excel', request()->query()) }}" class="btn btn-success btn-sm">
                            <i class="fas fa-file-excel mr-1" aria-hidden="true"></i> Exportar Excel
                        </a>
                    </div>
                    @can('Prueba Pozos Crear')
                        <div>
                            <a href="{{ route('admin.sucursal.well-tests.create') }}" class="btn btn-primary btn-sm">
                                <i class="fas fa-plus mr-1" aria-hidden="true"></i> Nueva Prueba
                            </a>
                        </div>
                    @endcan
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Listado de Pruebas a Pozos</h3>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped table-hover table-sm mb-0">
                    <thead class="thead-light">
                        <tr>
                            <th>Fecha</th>
                            <th>N° Reporte</th>
                            <th>Pozo</th>
                            <th>Campo</th>
                            <th>Cliente</th>
                            <th>Contrato</th>
                            <th>Método</th>
                            <th class="text-right">Q.PET BTPD</th>
                            <th class="text-right">Q.PET BNPD</th>
                            <th class="text-right">% H2O BSW</th>
                            <th class="text-right">Q.Gas/Total (MPCPD)</th>
                            <th class="text-right">RGP (PC/BN)</th>
                            <th class="text-right">Velocidad (RPM, SPM)</th>
                            <th class="text-right">DILUENTE BPD</th>
                            <th class="text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($wellTests as $wellTest)
                            <tr>
                                <td class="text-nowrap">{{ optional($wellTest->test_date)->format('d/m/Y') ?? '—' }}</td>
                                <td class="text-nowrap font-weight-bold">{{ $wellTest->report_number ?? '—' }}</td>
                                <td>{{ $wellTest->well_name ?? '—' }}</td>
                                <td>{{ $wellTest->field_name ?? '—' }}</td>
                                <td>{{ $wellTest->client_name ?? '—' }}</td>
                                <td>
                                    @if ($wellTest->contract_name || $wellTest->contract_number)
                                        <div>{{ $wellTest->contract_name ?? '—' }}</div>
                                        @if ($wellTest->contract_number)
                                            <small class="text-muted">{{ $wellTest->contract_number }}</small>
                                        @endif
                                    @else
                                        —
                                    @endif
                                </td>
                                <td>{{ $wellTest->method ?? '—' }}</td>
                                <td class="text-right text-nowrap">
                                    {{ $wellTest->avg_qpet_btpd !== null ? number_format((float) $wellTest->avg_qpet_btpd, 2) : '—' }}
                                </td>
                                <td class="text-right text-nowrap">
                                    {{ $wellTest->avg_qpet_bnpd !== null ? number_format((float) $wellTest->avg_qpet_bnpd, 2) : '—' }}
                                </td>
                                <td class="text-right text-nowrap">
                                    {{ $wellTest->avg_h2o_bsw !== null ? number_format((float) $wellTest->avg_h2o_bsw, 2) : '—' }}
                                </td>
                                <td class="text-right text-nowrap">
                                    {{ $wellTest->avg_qgas_total !== null ? number_format((float) $wellTest->avg_qgas_total, 2) : '—' }}
                                </td>
                                <td class="text-right text-nowrap">
                                    {{ $wellTest->avg_rgp !== null ? number_format((float) $wellTest->avg_rgp, 2) : '—' }}
                                </td>
                                <td class="text-right text-nowrap">
                                    {{ data_get($wellTest, 'operational_details.operational_params.speed') ?: '—' }}
                                </td>
                                <td class="text-right text-nowrap">
                                    {{ data_get($wellTest, 'averages_extra.diluente_bpd') !== null && data_get($wellTest, 'averages_extra.diluente_bpd') !== '' ? number_format((float) data_get($wellTest, 'averages_extra.diluente_bpd'), 2) : '—' }}
                                </td>
                                <td class="text-center text-nowrap">
                                    <div class="btn-group btn-group-sm" role="group" aria-label="Acciones de prueba a pozo">
                                        <a
                                            href="{{ route('admin.sucursal.well-tests.show', $wellTest) }}"
                                            class="btn btn-info"
                                            title="Ver detalle"
                                            aria-label="Ver detalle del reporte {{ $wellTest->report_number }}"
                                        >
                                            <i class="fas fa-eye" aria-hidden="true"></i>
                                        </a>
                                        @can('Prueba Pozos Editar')
                                            <a
                                                href="{{ route('admin.sucursal.well-tests.edit', $wellTest) }}"
                                                class="btn btn-warning"
                                                title="Editar"
                                                aria-label="Editar reporte {{ $wellTest->report_number }}"
                                            >
                                                <i class="fas fa-edit" aria-hidden="true"></i>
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
                                                <button
                                                    type="submit"
                                                    class="btn btn-danger btn-sm"
                                                    title="Eliminar"
                                                    aria-label="Eliminar reporte {{ $wellTest->report_number }}"
                                                >
                                                    <i class="fas fa-trash" aria-hidden="true"></i>
                                                </button>
                                            </form>
                                        @endcan
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="15" class="text-center py-4 text-muted">
                                    <i class="fas fa-info-circle fa-lg mb-2 d-block" aria-hidden="true"></i>
                                    No se encontraron pruebas a pozos con los criterios seleccionados.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if ($wellTests->hasPages())
            <div class="card-footer clearfix">
                <div class="float-right">
                    {{ $wellTests->links() }}
                </div>
            </div>
        @endif
    </div>
@stop
