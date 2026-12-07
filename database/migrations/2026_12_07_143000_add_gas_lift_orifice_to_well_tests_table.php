<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('well_tests', function (Blueprint $table) {
            $table->string('gas_lift_orifice', 20)->nullable()->after('method');
        });
    }

    public function down(): void
    {
        Schema::table('well_tests', function (Blueprint $table) {
            $table->dropColumn('gas_lift_orifice');
        });
    }
};
