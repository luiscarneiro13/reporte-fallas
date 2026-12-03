<?php

namespace App\Http\Requests\V1;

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
        return [
            'contract_name' => 'required|string|max:255',
            'contract_number' => 'required|string|max:255',
            'test_date' => 'required|date',
            'report_number' => 'required|string|max:255',
            'client_name' => 'required|string|max:255',
            'field_name' => 'required|string|max:255',
            'well_name' => 'required|string|max:255',
            'avg_qpet_btpd' => 'required|numeric',
            'avg_h2o_bsw' => 'required|numeric',
            'avg_qpet_bnpd' => 'required|numeric',

            'reservoir' => 'nullable|string|max:255',
            'sand' => 'nullable|string|max:255',
            'destination_station' => 'nullable|string|max:255',
            'method' => 'nullable|string|max:255',
            'avg_qgas_total' => 'nullable|numeric',
            'avg_rgp' => 'nullable|numeric',
            'observations' => 'nullable|string',

            'operational_details' => 'nullable|array',
            'operational_details.*' => 'nullable|array',
            'operational_details.*.*' => 'nullable|string|max:100',

            'averages_extra' => 'nullable|array',
            'averages_extra.*' => 'nullable|numeric',
        ];
    }
}
