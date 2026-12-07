<?php

namespace App\Http\Requests\V1;

use App\Models\WellTestType;
use App\Services\WellTestSchemaService;
use Illuminate\Foundation\Http\FormRequest;

class WellTestRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $rules = [
            'well_test_type_id' => ['required', 'integer', 'exists:well_test_types,id'],
            'project_id' => ['nullable', 'integer', 'exists:projects,id'],

            'test_date' => ['required', 'date'],
            'report_number' => ['required', 'string', 'max:255'],
            'contract_name' => ['required_without:project_id', 'nullable', 'string', 'max:255'],
            'contract_number' => ['required_without:project_id', 'nullable', 'string', 'max:255'],
            'client_name' => ['required_without:project_id', 'nullable', 'string', 'max:255'],
            'field_name' => ['required', 'string', 'max:255'],
            'well_name' => ['required', 'string', 'max:255'],

            'reservoir' => ['nullable', 'string', 'max:255'],
            'sand' => ['nullable', 'string', 'max:255'],
            'destination_station' => ['nullable', 'string', 'max:255'],
            'gas_lift_orifice' => ['nullable', 'string', 'max:20'],
            'choke_diameter' => ['nullable', 'string', 'max:20'],
            'observations' => ['nullable', 'string'],

            'initial_conditions' => ['nullable', 'array'],
            'initial_conditions.*' => ['nullable', 'max:100'],

            'test_hours' => ['nullable', 'array'],
            'test_hours.*' => ['nullable', 'max:100'],
        ];

        $typeId = $this->input('well_test_type_id');
        if ($typeId) {
            $type = WellTestType::find($typeId);
            if ($type) {
                $schemaService = app(WellTestSchemaService::class);
                $rules = array_merge($rules, $schemaService->buildValidationRules($type));
            }
        }

        return $rules;
    }
}
