<?php

namespace Database\Seeders;

use App\Models\WellTestType;
use App\Services\WellTestSchemaService;
use Illuminate\Database\Seeder;

class WellTestTypeSeeder extends Seeder
{
    public function run(): void
    {
        $schemaService = app(WellTestSchemaService::class);

        foreach ($schemaService->defaultTypes() as $typeData) {
            WellTestType::updateOrCreate(
                ['code' => $typeData['code']],
                [
                    'name' => $typeData['name'],
                    'fields_schema' => $typeData['fields_schema'],
                    'is_active' => $typeData['is_active'] ?? true,
                ]
            );
        }
    }
}
