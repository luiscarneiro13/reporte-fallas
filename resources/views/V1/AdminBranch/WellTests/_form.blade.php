@if ($errors->any())
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <button type="button" class="close" data-dismiss="alert" aria-label="Cerrar">
            <span aria-hidden="true">&times;</span>
        </button>
        <h5 class="alert-heading">
            <i class="icon fas fa-ban mr-1" aria-hidden="true"></i> Por favor corrija los siguientes errores:
        </h5>
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

{{-- Bloque 1: Datos Generales (Columnas directas) --}}
<div class="card card-outline card-primary">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-file-alt mr-1" aria-hidden="true"></i> 1. Información General (REG-PP-07)</h3>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-4 mb-3">
                <label for="contract_name">Nombre del Contrato <span class="text-danger">*</span></label>
                <input
                    type="text"
                    name="contract_name"
                    id="contract_name"
                    required
                    class="form-control @error('contract_name') is-invalid @enderror"
                    value="{{ old('contract_name', data_get($wellTest ?? null, 'contract_name')) }}"
                >
                @error('contract_name')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="col-md-3 mb-3">
                <label for="contract_number">N° Contrato <span class="text-danger">*</span></label>
                <input
                    type="text"
                    name="contract_number"
                    id="contract_number"
                    required
                    class="form-control @error('contract_number') is-invalid @enderror"
                    value="{{ old('contract_number', data_get($wellTest ?? null, 'contract_number')) }}"
                >
                @error('contract_number')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="col-md-2 mb-3">
                <label for="test_date">Fecha <span class="text-danger">*</span></label>
                <input
                    type="date"
                    name="test_date"
                    id="test_date"
                    required
                    class="form-control @error('test_date') is-invalid @enderror"
                    value="{{ old('test_date', optional($wellTest->test_date ?? null)->format('Y-m-d')) }}"
                >
                @error('test_date')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="col-md-3 mb-3">
                <label for="report_number">N° Reporte <span class="text-danger">*</span></label>
                <input
                    type="text"
                    name="report_number"
                    id="report_number"
                    required
                    class="form-control @error('report_number') is-invalid @enderror"
                    value="{{ old('report_number', data_get($wellTest ?? null, 'report_number')) }}"
                >
                @error('report_number')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="col-md-4 mb-3">
                <label for="client_name">Cliente <span class="text-danger">*</span></label>
                <input
                    type="text"
                    name="client_name"
                    id="client_name"
                    required
                    class="form-control @error('client_name') is-invalid @enderror"
                    value="{{ old('client_name', data_get($wellTest ?? null, 'client_name')) }}"
                >
                @error('client_name')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="col-md-4 mb-3">
                <label for="field_name">Campo <span class="text-danger">*</span></label>
                <input
                    type="text"
                    name="field_name"
                    id="field_name"
                    required
                    class="form-control @error('field_name') is-invalid @enderror"
                    value="{{ old('field_name', data_get($wellTest ?? null, 'field_name')) }}"
                >
                @error('field_name')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="col-md-4 mb-3">
                <label for="well_name">Pozo <span class="text-danger">*</span></label>
                <input
                    type="text"
                    name="well_name"
                    id="well_name"
                    required
                    class="form-control @error('well_name') is-invalid @enderror"
                    value="{{ old('well_name', data_get($wellTest ?? null, 'well_name')) }}"
                >
                @error('well_name')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="col-md-4 mb-3">
                <label for="reservoir">Yacimiento</label>
                <input
                    type="text"
                    name="reservoir"
                    id="reservoir"
                    class="form-control @error('reservoir') is-invalid @enderror"
                    value="{{ old('reservoir', data_get($wellTest ?? null, 'reservoir')) }}"
                >
                @error('reservoir')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="col-md-4 mb-3">
                <label for="sand">Arena</label>
                <input
                    type="text"
                    name="sand"
                    id="sand"
                    class="form-control @error('sand') is-invalid @enderror"
                    value="{{ old('sand', data_get($wellTest ?? null, 'sand')) }}"
                >
                @error('sand')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="col-md-4 mb-3">
                <label for="destination_station">Estación dest.</label>
                <input
                    type="text"
                    name="destination_station"
                    id="destination_station"
                    class="form-control @error('destination_station') is-invalid @enderror"
                    value="{{ old('destination_station', data_get($wellTest ?? null, 'destination_station')) }}"
                >
                @error('destination_station')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>
        </div>
    </div>
</div>

{{-- Bloque 2: Condiciones Iniciales --}}
<div class="card card-outline card-info">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-tachometer-alt mr-1" aria-hidden="true"></i> 2. Condiciones Iniciales</h3>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-4 col-lg mb-3">
                <label for="initial_head_pressure">P. Cabezal (PSI)</label>
                <input
                    type="number"
                    step="0.01"
                    name="operational_details[initial_conditions][head_pressure]"
                    id="initial_head_pressure"
                    class="form-control @error('operational_details.initial_conditions.head_pressure') is-invalid @enderror"
                    value="{{ old('operational_details.initial_conditions.head_pressure', data_get($wellTest ?? null, 'operational_details.initial_conditions.head_pressure')) }}"
                >
                @error('operational_details.initial_conditions.head_pressure')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="col-md-4 col-lg mb-3">
                <label for="initial_casing_pressure">P. Casing (PSI)</label>
                <input
                    type="number"
                    step="0.01"
                    name="operational_details[initial_conditions][casing_pressure]"
                    id="initial_casing_pressure"
                    class="form-control @error('operational_details.initial_conditions.casing_pressure') is-invalid @enderror"
                    value="{{ old('operational_details.initial_conditions.casing_pressure', data_get($wellTest ?? null, 'operational_details.initial_conditions.casing_pressure')) }}"
                >
                @error('operational_details.initial_conditions.casing_pressure')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="col-md-4 col-lg mb-3">
                <label for="initial_line_pressure">P. Línea (PSI)</label>
                <input
                    type="number"
                    step="0.01"
                    name="operational_details[initial_conditions][line_pressure]"
                    id="initial_line_pressure"
                    class="form-control @error('operational_details.initial_conditions.line_pressure') is-invalid @enderror"
                    value="{{ old('operational_details.initial_conditions.line_pressure', data_get($wellTest ?? null, 'operational_details.initial_conditions.line_pressure')) }}"
                >
                @error('operational_details.initial_conditions.line_pressure')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="col-md-6 col-lg mb-3">
                <label for="initial_prod_line_pressure">P. Lín. Prod. (PSI)</label>
                <input
                    type="number"
                    step="0.01"
                    name="operational_details[initial_conditions][prod_line_pressure]"
                    id="initial_prod_line_pressure"
                    class="form-control @error('operational_details.initial_conditions.prod_line_pressure') is-invalid @enderror"
                    value="{{ old('operational_details.initial_conditions.prod_line_pressure', data_get($wellTest ?? null, 'operational_details.initial_conditions.prod_line_pressure')) }}"
                >
                @error('operational_details.initial_conditions.prod_line_pressure')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="col-md-6 col-lg mb-3">
                <label for="initial_prod_line_temp">T. Lín. Prod. (°F)</label>
                <input
                    type="number"
                    step="0.01"
                    name="operational_details[initial_conditions][prod_line_temp]"
                    id="initial_prod_line_temp"
                    class="form-control @error('operational_details.initial_conditions.prod_line_temp') is-invalid @enderror"
                    value="{{ old('operational_details.initial_conditions.prod_line_temp', data_get($wellTest ?? null, 'operational_details.initial_conditions.prod_line_temp')) }}"
                >
                @error('operational_details.initial_conditions.prod_line_temp')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>
        </div>
    </div>
</div>

{{-- Bloque 3: Parámetros Operacionales de Pozo --}}
<div class="card card-outline card-info">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-cogs mr-1" aria-hidden="true"></i> 3. Parámetros Operacionales de Pozo</h3>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-4 col-lg mb-3">
                <label for="method">Método</label>
                <input
                    type="text"
                    name="method"
                    id="method"
                    class="form-control @error('method') is-invalid @enderror"
                    value="{{ old('method', data_get($wellTest ?? null, 'method')) }}"
                >
                @error('method')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="col-md-4 col-lg mb-3">
                <label for="op_speed">Velocidad (RPM, SPM)</label>
                <input
                    type="text"
                    name="operational_details[operational_params][speed]"
                    id="op_speed"
                    class="form-control @error('operational_details.operational_params.speed') is-invalid @enderror"
                    value="{{ old('operational_details.operational_params.speed', data_get($wellTest ?? null, 'operational_details.operational_params.speed')) }}"
                >
                @error('operational_details.operational_params.speed')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="col-md-4 col-lg mb-3">
                <label for="op_torque">Torque (%, Lb/Ft)</label>
                <input
                    type="text"
                    name="operational_details[operational_params][torque]"
                    id="op_torque"
                    class="form-control @error('operational_details.operational_params.torque') is-invalid @enderror"
                    value="{{ old('operational_details.operational_params.torque', data_get($wellTest ?? null, 'operational_details.operational_params.torque')) }}"
                >
                @error('operational_details.operational_params.torque')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="col-md-6 col-lg mb-3">
                <label for="op_intensity">Intensidad (Amp.)</label>
                <input
                    type="text"
                    name="operational_details[operational_params][intensity]"
                    id="op_intensity"
                    class="form-control @error('operational_details.operational_params.intensity') is-invalid @enderror"
                    value="{{ old('operational_details.operational_params.intensity', data_get($wellTest ?? null, 'operational_details.operational_params.intensity')) }}"
                >
                @error('operational_details.operational_params.intensity')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="col-md-6 col-lg mb-3">
                <label for="op_voltage">Corriente (Volt.)</label>
                <input
                    type="text"
                    name="operational_details[operational_params][voltage]"
                    id="op_voltage"
                    class="form-control @error('operational_details.operational_params.voltage') is-invalid @enderror"
                    value="{{ old('operational_details.operational_params.voltage', data_get($wellTest ?? null, 'operational_details.operational_params.voltage')) }}"
                >
                @error('operational_details.operational_params.voltage')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>
        </div>
    </div>
</div>

{{-- Bloque 4: Horas de la Prueba --}}
<div class="card card-outline card-info">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-clock mr-1" aria-hidden="true"></i> 4. Horas de la Prueba</h3>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-4 col-lg mb-3">
                <label for="test_start_time">Hr. Inic.</label>
                <input
                    type="time"
                    name="operational_details[test_hours][start_time]"
                    id="test_start_time"
                    class="form-control @error('operational_details.test_hours.start_time') is-invalid @enderror"
                    value="{{ old('operational_details.test_hours.start_time', data_get($wellTest ?? null, 'operational_details.test_hours.start_time')) }}"
                >
                @error('operational_details.test_hours.start_time')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="col-md-4 col-lg mb-3">
                <label for="test_end_time">Hr. Fin</label>
                <input
                    type="time"
                    name="operational_details[test_hours][end_time]"
                    id="test_end_time"
                    class="form-control @error('operational_details.test_hours.end_time') is-invalid @enderror"
                    value="{{ old('operational_details.test_hours.end_time', data_get($wellTest ?? null, 'operational_details.test_hours.end_time')) }}"
                >
                @error('operational_details.test_hours.end_time')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="col-md-4 col-lg mb-3">
                <label for="test_stabilization_time">T. Estab.</label>
                <input
                    type="text"
                    name="operational_details[test_hours][stabilization_time]"
                    id="test_stabilization_time"
                    class="form-control @error('operational_details.test_hours.stabilization_time') is-invalid @enderror"
                    value="{{ old('operational_details.test_hours.stabilization_time', data_get($wellTest ?? null, 'operational_details.test_hours.stabilization_time')) }}"
                >
                @error('operational_details.test_hours.stabilization_time')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="col-md-6 col-lg mb-3">
                <label for="test_duration">T. Prueba</label>
                <input
                    type="text"
                    name="operational_details[test_hours][test_duration]"
                    id="test_duration"
                    class="form-control @error('operational_details.test_hours.test_duration') is-invalid @enderror"
                    value="{{ old('operational_details.test_hours.test_duration', data_get($wellTest ?? null, 'operational_details.test_hours.test_duration')) }}"
                >
                @error('operational_details.test_hours.test_duration')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="col-md-6 col-lg mb-3">
                <label for="test_dilution_ratio">Rel. Dil.</label>
                <input
                    type="text"
                    name="operational_details[test_hours][dilution_ratio]"
                    id="test_dilution_ratio"
                    class="form-control @error('operational_details.test_hours.dilution_ratio') is-invalid @enderror"
                    value="{{ old('operational_details.test_hours.dilution_ratio', data_get($wellTest ?? null, 'operational_details.test_hours.dilution_ratio')) }}"
                >
                @error('operational_details.test_hours.dilution_ratio')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>
        </div>
    </div>
</div>

{{-- Bloque 5: Datos Laboratorio --}}
<div class="card card-outline card-info">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-flask mr-1" aria-hidden="true"></i> 5. Datos Laboratorio</h3>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-4 col-lg mb-3">
                <label for="lab_api_form">°API/60°F (form.)</label>
                <input
                    type="text"
                    name="operational_details[lab_data][api_form]"
                    id="lab_api_form"
                    class="form-control @error('operational_details.lab_data.api_form') is-invalid @enderror"
                    value="{{ old('operational_details.lab_data.api_form', data_get($wellTest ?? null, 'operational_details.lab_data.api_form')) }}"
                >
                @error('operational_details.lab_data.api_form')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="col-md-4 col-lg mb-3">
                <label for="lab_api_mix">°API/60°F (mezc.)</label>
                <input
                    type="text"
                    name="operational_details[lab_data][api_mix]"
                    id="lab_api_mix"
                    class="form-control @error('operational_details.lab_data.api_mix') is-invalid @enderror"
                    value="{{ old('operational_details.lab_data.api_mix', data_get($wellTest ?? null, 'operational_details.lab_data.api_mix')) }}"
                >
                @error('operational_details.lab_data.api_mix')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="col-md-4 col-lg mb-3">
                <label for="lab_api_dil">°API/60°F (dil.)</label>
                <input
                    type="text"
                    name="operational_details[lab_data][api_dil]"
                    id="lab_api_dil"
                    class="form-control @error('operational_details.lab_data.api_dil') is-invalid @enderror"
                    value="{{ old('operational_details.lab_data.api_dil', data_get($wellTest ?? null, 'operational_details.lab_data.api_dil')) }}"
                >
                @error('operational_details.lab_data.api_dil')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="col-md-6 col-lg mb-3">
                <label for="lab_h2o_form">% H2O (form.)</label>
                <input
                    type="text"
                    name="operational_details[lab_data][h2o_form]"
                    id="lab_h2o_form"
                    class="form-control @error('operational_details.lab_data.h2o_form') is-invalid @enderror"
                    value="{{ old('operational_details.lab_data.h2o_form', data_get($wellTest ?? null, 'operational_details.lab_data.h2o_form')) }}"
                >
                @error('operational_details.lab_data.h2o_form')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="col-md-6 col-lg mb-3">
                <label for="lab_h2o_dil">% H2O (diluente)</label>
                <input
                    type="text"
                    name="operational_details[lab_data][h2o_dil]"
                    id="lab_h2o_dil"
                    class="form-control @error('operational_details.lab_data.h2o_dil') is-invalid @enderror"
                    value="{{ old('operational_details.lab_data.h2o_dil', data_get($wellTest ?? null, 'operational_details.lab_data.h2o_dil')) }}"
                >
                @error('operational_details.lab_data.h2o_dil')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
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
        <h6 class="text-muted text-uppercase font-weight-bold mb-3">Promedios Principales</h6>
        <div class="row">
            <div class="col-md-4 col-lg mb-3">
                <label for="avg_qpet_btpd">Q.PET BTPD <span class="text-danger">*</span></label>
                <input
                    type="number"
                    step="0.01"
                    required
                    name="avg_qpet_btpd"
                    id="avg_qpet_btpd"
                    class="form-control @error('avg_qpet_btpd') is-invalid @enderror"
                    value="{{ old('avg_qpet_btpd', data_get($wellTest ?? null, 'avg_qpet_btpd')) }}"
                >
                @error('avg_qpet_btpd')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="col-md-4 col-lg mb-3">
                <label for="avg_qpet_bnpd">Q.PET BNPD <span class="text-danger">*</span></label>
                <input
                    type="number"
                    step="0.01"
                    required
                    name="avg_qpet_bnpd"
                    id="avg_qpet_bnpd"
                    class="form-control @error('avg_qpet_bnpd') is-invalid @enderror"
                    value="{{ old('avg_qpet_bnpd', data_get($wellTest ?? null, 'avg_qpet_bnpd')) }}"
                >
                @error('avg_qpet_bnpd')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="col-md-4 col-lg mb-3">
                <label for="avg_h2o_bsw">% H2O BSW <span class="text-danger">*</span></label>
                <input
                    type="number"
                    step="0.01"
                    required
                    name="avg_h2o_bsw"
                    id="avg_h2o_bsw"
                    class="form-control @error('avg_h2o_bsw') is-invalid @enderror"
                    value="{{ old('avg_h2o_bsw', data_get($wellTest ?? null, 'avg_h2o_bsw')) }}"
                >
                @error('avg_h2o_bsw')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="col-md-6 col-lg mb-3">
                <label for="avg_qgas_total">Q.Gas/Total (MPCPD)</label>
                <input
                    type="number"
                    step="0.01"
                    name="avg_qgas_total"
                    id="avg_qgas_total"
                    class="form-control @error('avg_qgas_total') is-invalid @enderror"
                    value="{{ old('avg_qgas_total', data_get($wellTest ?? null, 'avg_qgas_total')) }}"
                >
                @error('avg_qgas_total')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="col-md-6 col-lg mb-3">
                <label for="avg_rgp">RGP (PC/BN)</label>
                <input
                    type="number"
                    step="0.01"
                    name="avg_rgp"
                    id="avg_rgp"
                    class="form-control @error('avg_rgp') is-invalid @enderror"
                    value="{{ old('avg_rgp', data_get($wellTest ?? null, 'avg_rgp')) }}"
                >
                @error('avg_rgp')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>
        </div>

        <hr>
        <h6 class="text-muted text-uppercase font-weight-bold mb-3">Promedios Adicionales</h6>
        <div class="row">
            <div class="col-md-3 mb-3">
                <label for="avg_extra_qpet_acum">Q.PET ACUM</label>
                <input
                    type="number"
                    step="0.01"
                    name="averages_extra[qpet_acum]"
                    id="avg_extra_qpet_acum"
                    class="form-control @error('averages_extra.qpet_acum') is-invalid @enderror"
                    value="{{ old('averages_extra.qpet_acum', data_get($wellTest ?? null, 'averages_extra.qpet_acum')) }}"
                >
                @error('averages_extra.qpet_acum')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="col-md-3 mb-3">
                <label for="avg_extra_qpet_bbpd">Q.PET BBPD</label>
                <input
                    type="number"
                    step="0.01"
                    name="averages_extra[qpet_bbpd]"
                    id="avg_extra_qpet_bbpd"
                    class="form-control @error('averages_extra.qpet_bbpd') is-invalid @enderror"
                    value="{{ old('averages_extra.qpet_bbpd', data_get($wellTest ?? null, 'averages_extra.qpet_bbpd')) }}"
                >
                @error('averages_extra.qpet_bbpd')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="col-md-3 mb-3">
                <label for="avg_extra_qh2o_bpd">Q.H2O BPD</label>
                <input
                    type="number"
                    step="0.01"
                    name="averages_extra[qh2o_bpd]"
                    id="avg_extra_qh2o_bpd"
                    class="form-control @error('averages_extra.qh2o_bpd') is-invalid @enderror"
                    value="{{ old('averages_extra.qh2o_bpd', data_get($wellTest ?? null, 'averages_extra.qh2o_bpd')) }}"
                >
                @error('averages_extra.qh2o_bpd')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="col-md-3 mb-3">
                <label for="avg_extra_diluente_bpd">DILUENTE BPD</label>
                <input
                    type="number"
                    step="0.01"
                    name="averages_extra[diluente_bpd]"
                    id="avg_extra_diluente_bpd"
                    class="form-control @error('averages_extra.diluente_bpd') is-invalid @enderror"
                    value="{{ old('averages_extra.diluente_bpd', data_get($wellTest ?? null, 'averages_extra.diluente_bpd')) }}"
                >
                @error('averages_extra.diluente_bpd')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="col-md-3 mb-3">
                <label for="avg_extra_qgas_iny">Q.Gas/Iny. (MPCPD)</label>
                <input
                    type="number"
                    step="0.01"
                    name="averages_extra[qgas_iny]"
                    id="avg_extra_qgas_iny"
                    class="form-control @error('averages_extra.qgas_iny') is-invalid @enderror"
                    value="{{ old('averages_extra.qgas_iny', data_get($wellTest ?? null, 'averages_extra.qgas_iny')) }}"
                >
                @error('averages_extra.qgas_iny')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="col-md-3 mb-3">
                <label for="avg_extra_qgas_form">Q.Gas/Form. (MPCPD)</label>
                <input
                    type="number"
                    step="0.01"
                    name="averages_extra[qgas_form]"
                    id="avg_extra_qgas_form"
                    class="form-control @error('averages_extra.qgas_form') is-invalid @enderror"
                    value="{{ old('averages_extra.qgas_form', data_get($wellTest ?? null, 'averages_extra.qgas_form')) }}"
                >
                @error('averages_extra.qgas_form')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="col-md-3 mb-3">
                <label for="avg_extra_temp_equip">T.Equip. (°F)</label>
                <input
                    type="number"
                    step="0.01"
                    name="averages_extra[temp_equip]"
                    id="avg_extra_temp_equip"
                    class="form-control @error('averages_extra.temp_equip') is-invalid @enderror"
                    value="{{ old('averages_extra.temp_equip', data_get($wellTest ?? null, 'averages_extra.temp_equip')) }}"
                >
                @error('averages_extra.temp_equip')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="col-md-3 mb-3">
                <label for="avg_extra_p_cab">P.Cab. (PSI)</label>
                <input
                    type="number"
                    step="0.01"
                    name="averages_extra[p_cab]"
                    id="avg_extra_p_cab"
                    class="form-control @error('averages_extra.p_cab') is-invalid @enderror"
                    value="{{ old('averages_extra.p_cab', data_get($wellTest ?? null, 'averages_extra.p_cab')) }}"
                >
                @error('averages_extra.p_cab')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="col-md-4 mb-3">
                <label for="avg_extra_p_csg">P.Csg. (PSI)</label>
                <input
                    type="number"
                    step="0.01"
                    name="averages_extra[p_csg]"
                    id="avg_extra_p_csg"
                    class="form-control @error('averages_extra.p_csg') is-invalid @enderror"
                    value="{{ old('averages_extra.p_csg', data_get($wellTest ?? null, 'averages_extra.p_csg')) }}"
                >
                @error('averages_extra.p_csg')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="col-md-4 mb-3">
                <label for="avg_extra_p_equip">P.Equip. (PSI)</label>
                <input
                    type="number"
                    step="0.01"
                    name="averages_extra[p_equip]"
                    id="avg_extra_p_equip"
                    class="form-control @error('averages_extra.p_equip') is-invalid @enderror"
                    value="{{ old('averages_extra.p_equip', data_get($wellTest ?? null, 'averages_extra.p_equip')) }}"
                >
                @error('averages_extra.p_equip')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="col-md-4 mb-3">
                <label for="avg_extra_p_iny">P. Iny. (PSI)</label>
                <input
                    type="number"
                    step="0.01"
                    name="averages_extra[p_iny]"
                    id="avg_extra_p_iny"
                    class="form-control @error('averages_extra.p_iny') is-invalid @enderror"
                    value="{{ old('averages_extra.p_iny', data_get($wellTest ?? null, 'averages_extra.p_iny')) }}"
                >
                @error('averages_extra.p_iny')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>
        </div>
    </div>
</div>

{{-- Bloque 7: Observaciones --}}
<div class="card card-outline card-secondary">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-comment-alt mr-1" aria-hidden="true"></i> 7. Observaciones</h3>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-12">
                <label for="observations">Observaciones</label>
                <textarea
                    name="observations"
                    id="observations"
                    rows="3"
                    class="form-control @error('observations') is-invalid @enderror"
                >{{ old('observations', data_get($wellTest ?? null, 'observations')) }}</textarea>
                @error('observations')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>
        </div>
    </div>
</div>
