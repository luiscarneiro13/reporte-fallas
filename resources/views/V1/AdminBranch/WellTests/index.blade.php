{{-- Listado de Prueba a Pozos --}}
@extends('adminlte::page')
@section('title', 'Prueba a Pozos')
@section('titleSup', 'Prueba a Pozos LUIS')

@section('content_header')
@stop

@section('content')
    <x-alert />

    @php
        $headers = [
            ['label' => 'Fecha', 'field' => 'test_date'],
            ['label' => 'N° Reporte', 'field' => 'report_number'],
            ['label' => 'Tipo de Prueba', 'field' => 'method'],
            ['label' => 'Pozo', 'field' => 'well_name'],
            ['label' => 'Campo', 'field' => 'field_name'],
            ['label' => 'Cliente', 'field' => 'client_name'],
            ['label' => 'Contrato', 'field' => null],
            ['label' => 'Q.PET BBPD', 'field' => 'avg_qpet_bbpd'],
            ['label' => 'Q.PET BNPD', 'field' => 'avg_qpet_bnpd'],
            ['label' => '% H2O BSW', 'field' => 'avg_h2o_bsw'],
            ['label' => 'Q.Gas/Form.', 'field' => 'avg_qgas_form'],
            ['label' => 'RGP', 'field' => 'avg_rgp'],
            ['label' => '', 'field' => null],
        ];

        $hasFilters =
            filled(request('query')) ||
            filled(request('from')) ||
            filled(request('to')) ||
            filled(request('well_test_type_id'));
    @endphp

    <div class="card">
        <div class="card-body">
            <div id="table2_wrapper" class="dataTables_wrapper dt-bootstrap4 no-footer">
                <form method="GET" action="{{ route('admin.sucursal.well-tests.index') }}">
                    <div class="row mb-2 align-items-end">
                        <div class="col-md-3">
                            <label for="well_test_type_id" class="mb-1">Tipo de Prueba</label>
                            <select name="well_test_type_id" id="well_test_type_id" class="form-control">
                                <option value="">Todos los tipos</option>
                                @foreach ($wellTestTypes ?? [] as $type)
                                    <option
                                        value="{{ $type->id }}"
                                        {{ (string) request('well_test_type_id') === (string) $type->id ? 'selected' : '' }}
                                    >
                                        {{ $type->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-2 mt-2 mt-md-0">
                            <label for="from" class="mb-1">Desde</label>
                            <input
                                type="date"
                                name="from"
                                id="from"
                                class="form-control"
                                value="{{ request('from') }}"
                            >
                        </div>

                        <div class="col-md-2 mt-2 mt-md-0">
                            <label for="to" class="mb-1">Hasta</label>
                            <input
                                type="date"
                                name="to"
                                id="to"
                                class="form-control"
                                value="{{ request('to') }}"
                            >
                        </div>

                        <div class="col-md-3 mt-2 mt-md-0">
                            <label for="query" class="mb-1">Búsqueda</label>
                            <input
                                type="text"
                                name="query"
                                id="query"
                                class="form-control"
                                value="{{ request('query') }}"
                                placeholder="Pozo, campo, cliente, contrato..."
                            >
                        </div>

                        <div class="col-md-2 d-flex mt-3 mt-md-0">
                            <div style="flex: 1;">
                                <button type="submit" class="btn btn-primary btn-block" title="Aplicar filtros">
                                    <i class="fas fa-search"></i>
                                </button>
                            </div>
                            <div style="flex: 1;" class="ml-2">
                                <a
                                    href="{{ route('admin.sucursal.well-tests.index') }}"
                                    class="btn btn-secondary btn-block {{ $hasFilters ? '' : 'invisible' }}"
                                    title="Quitar Filtros"
                                >
                                    <i class="fas fa-times"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </form>

                <div class="row mb-2">
                    <div class="col-12 d-flex justify-content-between align-items-center">
                        <div>
                            <a
                                href="{{ route('well-tests.excel', request()->query()) }}"
                                class="btn btn-success"
                                title="Exportar a Excel con Filtros"
                            >
                                <i class="fas fa-file-excel"></i>
                            </a>
                        </div>
                        @can('Prueba Pozos Crear')
                            <div>
                                <a href="{{ route('admin.sucursal.well-tests.create') }}" class="btn btn-primary">
                                    <i class="fas fa-plus mr-1"></i> Nueva Prueba
                                </a>
                            </div>
                        @endcan
                    </div>
                </div>

                <div class="row">
                    <div class="col-sm-12">
                        <div class="table-responsive">
                            <table id="table2" style="width: 100%;"
                                class="table table-bordered table-hover table-striped dataTable no-footer">
                                <thead class="thead-dark">
                                    <tr role="row">
                                        @foreach ($headers as $header)
                                            <x-sortable-th
                                                :label="$header['label']"
                                                :field="$header['field'] ?? null"
                                                :sortBy="$sortBy ?? null"
                                                :sortDir="$sortDir ?? 'asc'"
                                            />
                                        @endforeach
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($wellTests as $wellTest)
                                        <tr>
                                            <td class="text-nowrap">{{ optional($wellTest->test_date)->format('d/m/Y') ?? '—' }}</td>
                                            <td class="text-nowrap font-weight-bold">{{ $wellTest->report_number ?? '—' }}</td>
                                            <td class="text-nowrap">{{ $wellTest->type?->name ?? $wellTest->method ?? '—' }}</td>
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
                                            <td class="text-right text-nowrap">
                                                {{ $wellTest->avg_qpet_bbpd !== null ? number_format((float) $wellTest->avg_qpet_bbpd, 2) : '—' }}
                                            </td>
                                            <td class="text-right text-nowrap">
                                                {{ $wellTest->avg_qpet_bnpd !== null ? number_format((float) $wellTest->avg_qpet_bnpd, 2) : '—' }}
                                            </td>
                                            <td class="text-right text-nowrap">
                                                {{ $wellTest->avg_h2o_bsw !== null ? number_format((float) $wellTest->avg_h2o_bsw, 2) : '—' }}
                                            </td>
                                            <td class="text-right text-nowrap">
                                                {{ $wellTest->avg_qgas_form !== null ? number_format((float) $wellTest->avg_qgas_form, 2) : '—' }}
                                            </td>
                                            <td class="text-right text-nowrap">
                                                {{ $wellTest->avg_rgp !== null ? number_format((float) $wellTest->avg_rgp, 2) : '—' }}
                                            </td>
                                            <td>
                                                <div class="input-group" style="cursor:pointer;">
                                                    <div>
                                                        <a class="dropdown-toggle btn-sm btn-dark" data-toggle="dropdown"></a>
                                                        <div class="dropdown-menu dropdown-menu-right">
                                                            <a class="dropdown-item" href="{{ route('admin.sucursal.well-tests.show', $wellTest) }}">
                                                                <i class="fas fa-eye">&nbsp;</i>
                                                                Ver detalle
                                                            </a>

                                                            @can('Prueba Pozos Editar')
                                                                <a class="dropdown-item" href="{{ route('admin.sucursal.well-tests.edit', $wellTest) }}">
                                                                    <i class="fa fa-edit">&nbsp;</i>
                                                                    Editar
                                                                </a>
                                                            @endcan

                                                            @can('Prueba Pozos Eliminar')
                                                                <div class="dropdown-divider"></div>
                                                                <form class="formEliminar"
                                                                    action="{{ route('admin.sucursal.well-tests.destroy', $wellTest) }}"
                                                                    method="post">
                                                                    @csrf
                                                                    @method('delete')
                                                                    <button class="dropdown-item" type="submit">
                                                                        <i class="fa fa-trash">&nbsp;</i>
                                                                        Eliminar
                                                                    </button>
                                                                </form>
                                                            @endcan
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="{{ count($headers) }}" class="text-center py-4 text-muted">
                                                No se encontraron pruebas a pozos con los criterios seleccionados.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="row mt-2">
                    <div class="col-sm-12 col-md-5">
                        <div class="dataTables_info" id="table2_info" role="status" aria-live="polite">
                            Mostrando {{ $wellTests->firstItem() ?? 0 }} a {{ $wellTests->lastItem() ?? 0 }} de {{ $wellTests->total() }}
                            registros
                        </div>
                    </div>
                    <div class="col-sm-12 col-md-7">
                        <div class="dataTables_paginate paging_simple_numbers" id="table2_paginate">
                            {{ $wellTests->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@stop
