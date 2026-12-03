<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('well_tests', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('branch_id')->nullable()->index();
            $table->date('test_date')->index();
            $table->string('report_number')->index();
            $table->string('contract_name');
            $table->string('contract_number')->index();
            $table->string('client_name')->index();
            $table->string('field_name')->index();
            $table->string('well_name')->index();
            $table->string('reservoir')->nullable();
            $table->string('sand')->nullable();
            $table->string('destination_station')->nullable();
            $table->string('method')->nullable();
            $table->decimal('avg_qpet_btpd', 12, 2);
            $table->decimal('avg_qpet_bnpd', 12, 2);
            $table->decimal('avg_h2o_bsw', 8, 2);
            $table->decimal('avg_qgas_total', 12, 2)->nullable();
            $table->decimal('avg_rgp', 14, 2)->nullable();
            $table->text('observations')->nullable();
            $table->json('operational_details')->nullable();
            $table->json('averages_extra')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('well_tests');
    }
};
