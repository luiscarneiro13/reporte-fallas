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

{{-- Bloque 1: Información General --}}
<div class="card card-outline card-primary">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-file-alt mr-1" aria-hidden="true"></i> 1. Información General</h3>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="project_id">Contrato (Proyecto)</label>
                <select
                    name="project_id"
                    id="project_id"
                    class="select2 form-control @error('project_id') is-invalid @enderror"
                >
                    <option value="">-- Seleccione un contrato --</option>
                    @foreach ($projectsWithContract ?? [] as $project)
                        <option
                            value="{{ $project->id }}"
                            data-contract-number="{{ $project->contract_number }}"
                            data-contract-name="{{ $project->name }}"
                            data-client-name="{{ $project->customer->name ?? '' }}"
                            {{ (string) old('project_id', data_get($wellTest ?? null, 'project_id')) === (string) $project->id ? 'selected' : '' }}
                        >
                            {{ $project->contract_number }} — {{ $project->name }}@if (!empty($project->customer->name)) ({{ $project->customer->name }})@endif
                        </option>
                    @endforeach
                </select>
                @error('project_id')
                    <span class="invalid-feedback d-block">{{ $message }}</span>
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

            <div class="col-md-3 mb-3">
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

            <div class="col-md-5 mb-3">
                <label for="contract_name">Nombre del Contrato <span class="text-danger">*</span></label>
                <input
                    type="text"
                    id="contract_name"
                    disabled
                    class="form-control @error('contract_name') is-invalid @enderror"
                    value="{{ old('contract_name', data_get($wellTest ?? null, 'contract_name')) }}"
                >
                <input
                    type="hidden"
                    name="contract_name"
                    id="contract_name_hidden"
                    value="{{ old('contract_name', data_get($wellTest ?? null, 'contract_name')) }}"
                >
                @error('contract_name')
                    <span class="invalid-feedback d-block">{{ $message }}</span>
                @enderror
            </div>

            <div class="col-md-3 mb-3">
                <label for="contract_number">N° Contrato <span class="text-danger">*</span></label>
                <input
                    type="text"
                    id="contract_number"
                    disabled
                    class="form-control @error('contract_number') is-invalid @enderror"
                    value="{{ old('contract_number', data_get($wellTest ?? null, 'contract_number')) }}"
                >
                <input
                    type="hidden"
                    name="contract_number"
                    id="contract_number_hidden"
                    value="{{ old('contract_number', data_get($wellTest ?? null, 'contract_number')) }}"
                >
                @error('contract_number')
                    <span class="invalid-feedback d-block">{{ $message }}</span>
                @enderror
            </div>

            <div class="col-md-4 mb-3">
                <label for="client_name">Cliente <span class="text-danger">*</span></label>
                <input
                    type="text"
                    id="client_name"
                    disabled
                    class="form-control @error('client_name') is-invalid @enderror"
                    value="{{ old('client_name', data_get($wellTest ?? null, 'client_name')) }}"
                >
                <input
                    type="hidden"
                    name="client_name"
                    id="client_name_hidden"
                    value="{{ old('client_name', data_get($wellTest ?? null, 'client_name')) }}"
                >
                @error('client_name')
                    <span class="invalid-feedback d-block">{{ $message }}</span>
                @enderror
            </div>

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
            <div class="col-md-3 mb-3">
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

            <div class="col-md-3 mb-3">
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

            <div class="col-md-3 mb-3">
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

            <div class="col-md-3 mb-3">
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

            <div class="col-md-3 mb-3">
                <label for="destination_station">Estación de descarga</label>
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

{{-- Bloque 3: Condiciones Iniciales --}}
<div class="card card-outline card-info">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-tachometer-alt mr-1" aria-hidden="true"></i> 3. Condiciones Iniciales</h3>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-4 col-lg mb-3">
                <label for="initial_head_pressure">P. Cabezal (PSI)</label>
                <input
                    type="number"
                    step="0.01"
                    name="initial_conditions[head_pressure]"
                    id="initial_head_pressure"
                    class="form-control @error('initial_conditions.head_pressure') is-invalid @enderror"
                    value="{{ old('initial_conditions.head_pressure', data_get($wellTest ?? null, 'initial_conditions.head_pressure')) }}"
                >
                @error('initial_conditions.head_pressure')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="col-md-4 col-lg mb-3">
                <label for="initial_casing_pressure">P. Casing (PSI)</label>
                <input
                    type="number"
                    step="0.01"
                    name="initial_conditions[casing_pressure]"
                    id="initial_casing_pressure"
                    class="form-control @error('initial_conditions.casing_pressure') is-invalid @enderror"
                    value="{{ old('initial_conditions.casing_pressure', data_get($wellTest ?? null, 'initial_conditions.casing_pressure')) }}"
                >
                @error('initial_conditions.casing_pressure')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="col-md-4 col-lg mb-3">
                <label for="initial_line_pressure">P. Línea (PSI)</label>
                <input
                    type="number"
                    step="0.01"
                    name="initial_conditions[line_pressure]"
                    id="initial_line_pressure"
                    class="form-control @error('initial_conditions.line_pressure') is-invalid @enderror"
                    value="{{ old('initial_conditions.line_pressure', data_get($wellTest ?? null, 'initial_conditions.line_pressure')) }}"
                >
                @error('initial_conditions.line_pressure')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="col-md-6 col-lg mb-3">
                <label for="initial_prod_line_pressure">P. Lín. Prod. (PSI)</label>
                <input
                    type="number"
                    step="0.01"
                    name="initial_conditions[prod_line_pressure]"
                    id="initial_prod_line_pressure"
                    class="form-control @error('initial_conditions.prod_line_pressure') is-invalid @enderror"
                    value="{{ old('initial_conditions.prod_line_pressure', data_get($wellTest ?? null, 'initial_conditions.prod_line_pressure')) }}"
                >
                @error('initial_conditions.prod_line_pressure')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="col-md-6 col-lg mb-3">
                <label for="initial_prod_line_temp">T. Lín. Prod. (°F)</label>
                <input
                    type="number"
                    step="0.01"
                    name="initial_conditions[prod_line_temp]"
                    id="initial_prod_line_temp"
                    class="form-control @error('initial_conditions.prod_line_temp') is-invalid @enderror"
                    value="{{ old('initial_conditions.prod_line_temp', data_get($wellTest ?? null, 'initial_conditions.prod_line_temp')) }}"
                >
                @error('initial_conditions.prod_line_temp')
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
            <div class="col-md-3 mb-3">
                <label for="test_start_time">Hr. Inic.</label>
                <input
                    type="time"
                    name="test_hours[start_time]"
                    id="test_start_time"
                    class="form-control @error('test_hours.start_time') is-invalid @enderror"
                    value="{{ old('test_hours.start_time', data_get($wellTest ?? null, 'test_hours.start_time')) }}"
                >
                @error('test_hours.start_time')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="col-md-3 mb-3">
                <label for="test_duration">T. Prueba</label>
                <input
                    type="text"
                    name="test_hours[test_duration]"
                    id="test_duration"
                    placeholder="Ej: 6 o 1:30 (horas)"
                    class="form-control @error('test_hours.test_duration') is-invalid @enderror"
                    value="{{ old('test_hours.test_duration', data_get($wellTest ?? null, 'test_hours.test_duration')) }}"
                >
                <small class="form-text text-muted">Ej: 6 o 1:30 (horas)</small>
                @error('test_hours.test_duration')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="col-md-3 mb-3">
                <label for="test_end_time">Hr. Fin <span class="badge badge-info ml-1">Calculado</span></label>
                <input
                    type="time"
                    id="test_end_time"
                    disabled
                    class="form-control @error('test_hours.end_time') is-invalid @enderror"
                    value="{{ old('test_hours.end_time', data_get($wellTest ?? null, 'test_hours.end_time')) }}"
                >
                <input
                    type="hidden"
                    name="test_hours[end_time]"
                    id="test_end_time_hidden"
                    value="{{ old('test_hours.end_time', data_get($wellTest ?? null, 'test_hours.end_time')) }}"
                >
                @error('test_hours.end_time')
                    <span class="invalid-feedback d-block">{{ $message }}</span>
                @enderror
            </div>

            <div class="col-md-3 mb-3">
                <label for="test_stabilization_time">T. Estab.</label>
                <input
                    type="text"
                    name="test_hours[stabilization_time]"
                    id="test_stabilization_time"
                    class="form-control @error('test_hours.stabilization_time') is-invalid @enderror"
                    value="{{ old('test_hours.stabilization_time', data_get($wellTest ?? null, 'test_hours.stabilization_time')) }}"
                >
                @error('test_hours.stabilization_time')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>
        </div>
    </div>
</div>

{{-- Bloque 5: Selección de Tipo de Prueba --}}
<div class="card card-outline card-primary">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-sliders-h mr-1" aria-hidden="true"></i> 5. Tipo de Prueba</h3>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-4 mb-3 mb-md-0">
                <label for="well_test_type_id">Método de Producción <span class="text-danger">*</span></label>
                <select
                    name="well_test_type_id"
                    id="well_test_type_id"
                    required
                    class="form-control @error('well_test_type_id') is-invalid @enderror"
                >
                    <option value="">-- Seleccione un tipo de prueba --</option>
                    @foreach ($wellTestTypes ?? [] as $type)
                        <option
                            value="{{ $type->id }}"
                            {{ (string) old('well_test_type_id', data_get($wellTest ?? null, 'well_test_type_id')) === (string) $type->id ? 'selected' : '' }}
                        >
                            {{ $type->name }}
                        </option>
                    @endforeach
                </select>
                @error('well_test_type_id')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>
            @php
                $gasLiftOrificeSizes = ['LIBRE'];
                for ($sixteenths = 4; $sixteenths <= 64; $sixteenths++) {
                    $whole = intdiv($sixteenths, 16);
                    $rem = $sixteenths % 16;
                    if ($rem === 0) {
                        $gasLiftOrificeSizes[] = $whole . '"';
                    } else {
                        $num = $rem;
                        $den = 16;
                        while ($num % 2 === 0 && $den % 2 === 0) {
                            $num = intdiv($num, 2);
                            $den = intdiv($den, 2);
                        }
                        $gasLiftOrificeSizes[] = ($whole > 0 ? $whole . ' ' : '') . $num . '/' . $den . '"';
                    }
                }
            @endphp
            <div class="col-md-4 mb-3 mb-md-0" id="gas_lift_orifice_wrapper" style="display: none;">
                <label for="gas_lift_orifice">Orificio de Gaslift</label>
                <select
                    name="gas_lift_orifice"
                    id="gas_lift_orifice"
                    class="form-control @error('gas_lift_orifice') is-invalid @enderror"
                >
                    <option value="">-- Seleccione una medida --</option>
                    @foreach ($gasLiftOrificeSizes as $size)
                        <option
                            value="{{ $size }}"
                            {{ (string) old('gas_lift_orifice', data_get($wellTest ?? null, 'gas_lift_orifice')) === (string) $size ? 'selected' : '' }}
                        >
                            {{ $size }}
                        </option>
                    @endforeach
                </select>
                <small class="form-text text-muted">Medida en pulgadas</small>
                @error('gas_lift_orifice')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>
            <div class="col-md-4 mb-3 mb-md-0" id="choke_diameter_wrapper" style="display: none;">
                <label for="choke_diameter">Diámetro de Choke</label>
                <select
                    name="choke_diameter"
                    id="choke_diameter"
                    class="form-control @error('choke_diameter') is-invalid @enderror"
                >
                    <option value="">-- Seleccione una medida --</option>
                    @foreach ($gasLiftOrificeSizes as $size)
                        <option
                            value="{{ $size }}"
                            {{ (string) old('choke_diameter', data_get($wellTest ?? null, 'choke_diameter')) === (string) $size ? 'selected' : '' }}
                        >
                            {{ $size }}
                        </option>
                    @endforeach
                </select>
                <small class="form-text text-muted">Medida en pulgadas</small>
                @error('choke_diameter')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>
        </div>
    </div>
</div>

{{-- Contenedor Dinámico por Tipo de Prueba --}}
<div id="dynamic-well-test-sections" aria-live="polite">
    <div class="alert alert-light border text-muted mb-3" role="status">
        <i class="fas fa-info-circle mr-1 text-info" aria-hidden="true"></i>
        Seleccione un tipo de prueba para cargar los campos correspondientes.
    </div>
</div>

{{-- Bloque Final: Observaciones --}}
<div class="card card-outline card-secondary">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-comment-alt mr-1" aria-hidden="true"></i> Observaciones</h3>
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
