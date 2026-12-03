<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class WellTestsExport implements FromCollection, WithHeadings, WithMapping
{
    public function __construct(private Collection $wellTests)
    {
    }

    public function collection(): Collection
    {
        return $this->wellTests;
    }

    public function headings(): array
    {
        return [
            'ID',
            'Nombre del Contrato',
            'N° Contrato',
            'Fecha',
            'N° Reporte',
            'Cliente',
            'Campo',
            'Pozo',
            'Yacimiento',
            'Arena',
            'Estación dest.',
            'P. Cabezal (PSI)',
            'P. Casing (PSI)',
            'P. Línea (PSI)',
            'P. Lín. Prod. (PSI)',
            'T. Lín. Prod. (°F)',
            'Método',
            'Velocidad (RPM, SPM)',
            'Torque (%, Lb/Ft)',
            'Intensidad (Amp.)',
            'Corriente (Volt.)',
            'Hr. Inic.',
            'Hr. Fin',
            'T. Estab.',
            'T. Prueba',
            'Rel. Dil.',
            '°API/60°F (form.)',
            '°API/60°F (mezc.)',
            '°API/60°F (dil.)',
            '% H2O (form.)',
            '% H2O (diluente)',
            'Q.PET ACUM',
            'Q.PET BTPD',
            'Q.PET BBPD',
            '% H2O BSW',
            'Q.H2O BPD',
            'DILUENTE BPD',
            'Q.PET BNPD',
            'Q.Gas/Total (MPCPD)',
            'Q.Gas/Iny. (MPCPD)',
            'Q.Gas/Form. (MPCPD)',
            'RGP (PC/BN)',
            'T.Equip. (°F)',
            'P.Cab. (PSI)',
            'P.Csg. (PSI)',
            'P.Equip. (PSI)',
            'P. Iny. (PSI)',
            'Observaciones',
        ];
    }

    public function map($wellTest): array
    {
        return [
            str_pad((string) $wellTest->id, 5, '0', STR_PAD_LEFT),
            $wellTest->contract_name,
            $wellTest->contract_number,
            optional($wellTest->test_date)->format('Y-m-d'),
            $wellTest->report_number,
            $wellTest->client_name,
            $wellTest->field_name,
            $wellTest->well_name,
            $wellTest->reservoir,
            $wellTest->sand,
            $wellTest->destination_station,
            data_get($wellTest->operational_details, 'initial_conditions.head_pressure'),
            data_get($wellTest->operational_details, 'initial_conditions.casing_pressure'),
            data_get($wellTest->operational_details, 'initial_conditions.line_pressure'),
            data_get($wellTest->operational_details, 'initial_conditions.prod_line_pressure'),
            data_get($wellTest->operational_details, 'initial_conditions.prod_line_temp'),
            $wellTest->method,
            data_get($wellTest->operational_details, 'operational_params.speed'),
            data_get($wellTest->operational_details, 'operational_params.torque'),
            data_get($wellTest->operational_details, 'operational_params.intensity'),
            data_get($wellTest->operational_details, 'operational_params.voltage'),
            data_get($wellTest->operational_details, 'test_hours.start_time'),
            data_get($wellTest->operational_details, 'test_hours.end_time'),
            data_get($wellTest->operational_details, 'test_hours.stabilization_time'),
            data_get($wellTest->operational_details, 'test_hours.test_duration'),
            data_get($wellTest->operational_details, 'test_hours.dilution_ratio'),
            data_get($wellTest->operational_details, 'lab_data.api_form'),
            data_get($wellTest->operational_details, 'lab_data.api_mix'),
            data_get($wellTest->operational_details, 'lab_data.api_dil'),
            data_get($wellTest->operational_details, 'lab_data.h2o_form'),
            data_get($wellTest->operational_details, 'lab_data.h2o_dil'),
            data_get($wellTest->averages_extra, 'qpet_acum'),
            $wellTest->avg_qpet_btpd,
            data_get($wellTest->averages_extra, 'qpet_bbpd'),
            $wellTest->avg_h2o_bsw,
            data_get($wellTest->averages_extra, 'qh2o_bpd'),
            data_get($wellTest->averages_extra, 'diluente_bpd'),
            $wellTest->avg_qpet_bnpd,
            $wellTest->avg_qgas_total,
            data_get($wellTest->averages_extra, 'qgas_iny'),
            data_get($wellTest->averages_extra, 'qgas_form'),
            $wellTest->avg_rgp,
            data_get($wellTest->averages_extra, 'temp_equip'),
            data_get($wellTest->averages_extra, 'p_cab'),
            data_get($wellTest->averages_extra, 'p_csg'),
            data_get($wellTest->averages_extra, 'p_equip'),
            data_get($wellTest->averages_extra, 'p_iny'),
            $wellTest->observations,
        ];
    }
}
