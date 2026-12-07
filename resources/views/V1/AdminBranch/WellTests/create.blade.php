@extends('adminlte::page')

@section('title', 'Nueva Prueba a Pozo')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap">
        <h1 class="m-0 text-dark">
            <i class="fas fa-plus-circle mr-2 text-primary" aria-hidden="true"></i>Nueva Prueba a Pozo
        </h1>
        <a href="{{ route('admin.sucursal.well-tests.index') }}" class="btn btn-default btn-sm">
            <i class="fas fa-arrow-left mr-1" aria-hidden="true"></i> Volver al listado
        </a>
    </div>
@stop

@section('content')
    <form action="{{ route('admin.sucursal.well-tests.store') }}" method="POST">
        @csrf

        @include('V1.AdminBranch.WellTests._form')

        <div class="card">
            <div class="card-body d-flex justify-content-end">
                <a href="{{ route('admin.sucursal.well-tests.index') }}" class="btn btn-default mr-2">
                    <i class="fas fa-times mr-1" aria-hidden="true"></i> Cancelar
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save mr-1" aria-hidden="true"></i> Guardar Prueba
                </button>
            </div>
        </div>
    </form>
@stop

@section('js')
    @include('V1.AdminBranch.WellTests._scripts')
@stop
