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
        Schema::table('forklifts', function (Blueprint $table) {
            $table->integer('rented')->default(0);
            $table->string('gas_certificate')->nullable();
            $table->string('ability_certificate')->nullable();
            $table->string('equipment_certificate')->nullable();
            $table->timestamp('gas_certificate_expiry')->nullable();
            $table->timestamp('ability_certificate_expiry')->nullable();
            $table->timestamp('equipment_certificate_expiry')->nullable();
            $table->timestamp('gas_certificate_renew')->nullable();
            $table->timestamp('ability_certificate_renew')->nullable();
            $table->timestamp('equipment_certificate_renew')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('forklifts', function (Blueprint $table) {
            //
        });
    }
};
