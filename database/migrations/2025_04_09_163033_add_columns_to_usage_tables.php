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
        Schema::table('forklift_usages', function (Blueprint $table) {
            $table->float('working_productivity')->nullable();
            $table->float('driving_productivity')->nullable();
            $table->float('operating_hours')->nullable();
        });

        Schema::table('warehouse_usages', function (Blueprint $table) {
            $table->float('working_productivity')->nullable();
            $table->float('driving_productivity')->nullable();
            $table->float('operating_hours')->nullable();
        });

        Schema::table('operator_usages', function (Blueprint $table) {
            $table->float('working_productivity')->nullable();
            $table->float('driving_productivity')->nullable();
            $table->float('operating_hours')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('forklift_usages', function (Blueprint $table) {
            $table->dropColumn('working_productivity');
            $table->dropColumn('driving_productivity');
            $table->dropColumn('operating_hours');
        });

        Schema::table('warehouse_usages', function (Blueprint $table) {
            $table->dropColumn('working_productivity');
            $table->dropColumn('driving_productivity');
            $table->dropColumn('operating_hours');
        });

        Schema::table('operator_usages', function (Blueprint $table) {
            $table->dropColumn('working_productivity');
            $table->dropColumn('driving_productivity');
            $table->dropColumn('operating_hours');
        });
    }
};
