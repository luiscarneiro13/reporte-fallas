@extends('adminlte::page')

@section('title', 'Editar Prueba a Pozo')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap">
        <h1 class="m-0 text-dark">
            <i class="fas fa-edit mr-2 text-warning" aria-hidden="true"></i>Editar Prueba a Pozo
            @if ($wellTest->report_number)
                <small class="text-muted">({{ $wellTest->report_number }})</small>
            @endif
        </h1>
        <div>
            <a href="{{ route('admin.sucursal.well-tests.show', $wellTest) }}" class="btn btn-info btn-sm mr-1">
                <i class="fas fa-eye mr-1" aria-hidden="true"></i> Ver detalle
            </a>
            <a href="{{ route('admin.sucursal.well-tests.index') }}" class="btn btn-default btn-sm">
                <i class="fas fa-arrow-left mr-1" aria-hidden="true"></i> Volver al listado
            </a>
        </div>
    </div>
@stop

@section('content')
    <form action="{{ route('admin.sucursal.well-tests.update', $wellTest) }}" method="POST">
        @csrf
        @method('PUT')

        @include('V1.AdminBranch.WellTests._form', ['wellTest' => $wellTest])

        <div class="card">
            <div class="card-body d-flex justify-content-end">
                <a href="{{ route('admin.sucursal.well-tests.index') }}" class="btn btn-default mr-2">
                    <i class="fas fa-times mr-1" aria-hidden="true"></i> Cancelar
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save mr-1" aria-hidden="true"></i> Actualizar Prueba
                </button>
            </div>
        </div>
    </form>
@stop

@section('js')
    @include('V1.AdminBranch.WellTests._scripts', ['wellTest' => $wellTest])
@stop
