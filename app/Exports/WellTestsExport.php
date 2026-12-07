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
            'Q.PET BTPD',
            'Q.PET BBPD',
            '% H2O BSW',
            'Q.H2O BPD',
            'DILUENTE BPD',
            'Q.PET BNPD',
            'Q.Gas/Total (MPCPD)',
            'Q.Gas/Iny. (MPCPD)',
            'Q.Gas/Form. (MPCGD)',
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
        $initial = is_array($wellTest->initial_conditions) ? $wellTest->initial_conditions : [];
        $hours = is_array($wellTest->test_hours) ? $wellTest->test_hours : [];
        $dynamic = is_array($wellTest->dynamic_values) ? $wellTest->dynamic_values : [];

        return [
            str_pad((string) $wellTest->id, 5, '0', STR_PAD_LEFT),
            $wellTest->contract_name,
            $wellTest->contract_number,
            optional($wellTest->test_date)->format('Y-m-d'),
            $wellTest->report_number,
            $wellTest->client_name,
            $wellTest->field_name,
            $wellTest->well_name,
            $wellTest->reservoir ?: '-',
            $wellTest->sand ?: '-',
            $wellTest->destination_station ?: '-',
            $this->textVal($initial, 'head_pressure', '-'),
            $this->textVal($initial, 'casing_pressure', '-'),
            $this->textVal($initial, 'line_pressure', '-'),
            $this->textVal($initial, 'prod_line_pressure', '-'),
            $this->textVal($initial, 'prod_line_temp', '-'),
            $wellTest->type->name ?? $wellTest->method ?? '-',
            $this->textVal($dynamic, 'speed', '-'),
            $this->textVal($dynamic, 'torque', '-'),
            $this->textVal($dynamic, 'intensity', '-'),
            $this->textVal($hours, 'start_time', '-'),
            $this->textVal($hours, 'end_time', '-'),
            $this->textVal($hours, 'stabilization_time', '-'),
            $this->textVal($hours, 'test_duration', '-'),
            $this->textVal($hours, 'dilution_ratio', 'N/A'),
            $this->labVal($dynamic, 'api_form', 'N/A'),
            $this->labVal($dynamic, 'api_mix', 'N/A'),
            $this->labVal($dynamic, 'api_dil', 'N/A'),
            $this->numVal($dynamic, 'h2o_form', (float) $wellTest->avg_h2o_bsw),
            $this->numVal($dynamic, 'h2o_dil', 0),
            $this->numVal($dynamic, 'btpd', 0),
            $this->numVal($dynamic, 'bbpd', (float) $wellTest->avg_qpet_bbpd),
            $this->numVal($dynamic, 'bsw', (float) $wellTest->avg_h2o_bsw),
            $this->numVal($dynamic, 'qh2o_bpd', 0),
            $this->numVal($dynamic, 'diluente_bpd', 0),
            $this->numVal($dynamic, 'bnpd', (float) $wellTest->avg_qpet_bnpd),
            $this->numVal($dynamic, 'qgas_total', 0),
            $this->numVal($dynamic, 'qgas_iny', 0),
            $this->numVal($dynamic, 'qgas_form', (float) ($wellTest->avg_qgas_form ?? 0)),
            $this->numVal($dynamic, 'rgp', (float) ($wellTest->avg_rgp ?? 0)),
            $this->numVal($dynamic, 'temp_equip', 0),
            $this->numVal($dynamic, 'p_cab', 0),
            $this->numVal($dynamic, 'p_csg', 0),
            $this->numVal($dynamic, 'p_equip', 0),
            $this->numVal($dynamic, 'p_iny', 0),
            $wellTest->observations ?? '',
        ];
    }

    private function textVal(array $source, string $key, string $default): string
    {
        if (!array_key_exists($key, $source) || $source[$key] === null || $source[$key] === '') {
            return $default;
        }

        return (string) $source[$key];
    }

    private function labVal(array $source, string $key, string $default): mixed
    {
        if (!array_key_exists($key, $source) || $source[$key] === null || $source[$key] === '') {
            return $default;
        }

        return $source[$key];
    }

    private function numVal(array $source, string $key, float|int $default): float|int
    {
        if (!array_key_exists($key, $source) || $source[$key] === null || $source[$key] === '') {
            return $default;
        }

        return is_numeric($source[$key]) ? (float) $source[$key] : $default;
    }
}
