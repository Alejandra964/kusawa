<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('forklift_inspections', function (Blueprint $table) {
            $table->id();
            $table->integer('operator_id')->nullable();
            $table->integer('forklift_id')->nullable();
            $table->string('radiator_level')->nullable();
            $table->string('radiator_level_remark')->nullable();
            $table->string('engine_oil')->nullable();
            $table->string('engine_oil_remark')->nullable();
            $table->string('hydraulic_oil')->nullable();
            $table->string('hydraulic_oil_remark')->nullable();
            $table->string('brake_fluid')->nullable();
            $table->string('brake_fluid_remark')->nullable();
            $table->string('battery_electrolyte')->nullable();
            $table->string('battery_electrolyte_remark')->nullable();
            $table->string('fuel')->nullable();
            $table->string('fuel_remark')->nullable();
            $table->string('Leaks')->nullable();
            $table->string('Leaks_remark')->nullable();
            $table->string('mast_chains')->nullable();
            $table->string('mast_chains_remark')->nullable();
            $table->string('hydraulic_drive')->nullable();
            $table->string('hydraulic_drive_remark')->nullable();
            $table->string('hydraulic_hoses')->nullable();
            $table->string('hydraulic_hoses_remark')->nullable();
            $table->string('mirrors')->nullable();
            $table->string('mirrors_remark')->nullable();
            $table->string('pedals')->nullable();
            $table->string('pedals_remark')->nullable();
            $table->string('tires')->nullable();
            $table->string('tires_remark')->nullable();
            $table->string('forks')->nullable();
            $table->string('forks_remark')->nullable();
            $table->string('retro_horn')->nullable();
            $table->string('retro_horn_remark')->nullable();
            $table->string('flasher_beacon')->nullable();
            $table->string('flasher_beacon_remark')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('forklift_inspections');
    }
};
