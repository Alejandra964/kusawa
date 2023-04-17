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
        Schema::create('maintenances', function (Blueprint $table) {
            $table->id();
            $table->integer('forklift_id');
            $table->integer('preventive')->default(0);
            $table->string('type');
            $table->float('odometer')->nullable();
            $table->integer('days')->nullable();
            $table->integer('hours')->nullable();
            $table->timestamp('maintenance_at')->nullable();
            $table->integer('status');
            $table->string('description')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('maintenances');
    }
};
