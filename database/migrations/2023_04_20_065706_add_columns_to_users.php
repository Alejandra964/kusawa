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
        Schema::table('users', function (Blueprint $table) {
            $table->string('training_image')->nullable();
            $table->timestamp('training_renew')->nullable();
            $table->timestamp('id_renew')->nullable();
            $table->timestamp('license_renew')->nullable();
            $table->timestamp('training_expiry')->nullable();
            $table->timestamp('id_expiry')->nullable();
            $table->timestamp('license_expiry')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            //
        });
    }
};
