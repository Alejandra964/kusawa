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
            $table->string('serie')->nullable();
            $table->string('b_sisa')->nullable();
            $table->string('dui')->nullable();
            $table->string('frm')->nullable();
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
