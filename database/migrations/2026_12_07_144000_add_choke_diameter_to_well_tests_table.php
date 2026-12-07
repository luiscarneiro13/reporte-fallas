<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('well_tests', function (Blueprint $table) {
            $table->string('choke_diameter', 20)->nullable()->after('gas_lift_orifice');
        });
    }

    public function down(): void
    {
        Schema::table('well_tests', function (Blueprint $table) {
            $table->dropColumn('choke_diameter');
        });
    }
};
