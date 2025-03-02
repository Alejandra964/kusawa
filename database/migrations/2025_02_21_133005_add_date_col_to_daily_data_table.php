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
            $table->date('usage_date')->nullable();
        });

        Schema::table('warehouse_usages', function (Blueprint $table) {
            $table->date('usage_date')->nullable();
        });

        Schema::table('operator_usages', function (Blueprint $table) {
            $table->date('usage_date')->nullable();
        });
    }   


    public function down(): void
    {
        Schema::table('forklift_usages', function (Blueprint $table) {
            $table->dropColumn('usage_date');
        });

        Schema::table('warehouse_usages', function (Blueprint $table) {
            $table->dropColumn('usage_date');
        });

        Schema::table('operator_usages', function (Blueprint $table) {
            $table->dropColumn('usage_date');
        });
    }
};
