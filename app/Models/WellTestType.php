<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WellTestType extends Model
{
    use HasFactory;

    protected $table = 'well_test_types';

    protected $fillable = [
        'code',
        'name',
        'fields_schema',
        'is_active',
    ];

    protected $casts = [
        'fields_schema' => 'array',
        'is_active' => 'boolean',
    ];

    public function wellTests()
    {
        return $this->hasMany(WellTest::class, 'well_test_type_id');
    }
}
