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
            $table->unsignedBigInteger('well_test_type_id')->index();
            $table->unsignedBigInteger('project_id')->nullable()->index();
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
            $table->json('initial_conditions')->nullable();
            $table->json('test_hours')->nullable();
            $table->json('dynamic_values')->nullable();
            $table->decimal('avg_qpet_bbpd', 12, 2)->default(0);
            $table->decimal('avg_qpet_bnpd', 12, 2)->default(0);
            $table->decimal('avg_h2o_bsw', 8, 2)->default(0);
            $table->decimal('avg_qgas_form', 12, 2)->nullable();
            $table->decimal('avg_rgp', 14, 2)->nullable();
            $table->text('observations')->nullable();
            $table->timestamps();

            $table->foreign('well_test_type_id')
                ->references('id')
                ->on('well_test_types');

            $table->foreign('project_id')
                ->references('id')
                ->on('projects')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('well_tests');
    }
};
