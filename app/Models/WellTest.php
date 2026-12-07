<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WellTest extends Model
{
    use HasFactory;

    protected $table = 'well_tests';

    protected $fillable = [
        'branch_id',
        'well_test_type_id',
        'project_id',
        'test_date',
        'report_number',
        'contract_name',
        'contract_number',
        'client_name',
        'field_name',
        'well_name',
        'reservoir',
        'sand',
        'destination_station',
        'method',
        'gas_lift_orifice',
        'choke_diameter',
        'initial_conditions',
        'test_hours',
        'dynamic_values',
        'avg_qpet_bbpd',
        'avg_qpet_bnpd',
        'avg_h2o_bsw',
        'avg_qgas_form',
        'avg_rgp',
        'observations',
    ];

    protected $casts = [
        'test_date' => 'date',
        'initial_conditions' => 'array',
        'test_hours' => 'array',
        'dynamic_values' => 'array',
    ];

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function type()
    {
        return $this->belongsTo(WellTestType::class, 'well_test_type_id');
    }

    public function project()
    {
        return $this->belongsTo(Project::class, 'project_id');
    }
}
