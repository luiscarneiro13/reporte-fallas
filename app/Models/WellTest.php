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
        'avg_qpet_btpd',
        'avg_qpet_bnpd',
        'avg_h2o_bsw',
        'avg_qgas_total',
        'avg_rgp',
        'observations',
        'operational_details',
        'averages_extra',
    ];

    protected $casts = [
        'test_date' => 'date',
        'operational_details' => 'array',
        'averages_extra' => 'array',
    ];

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }
}
