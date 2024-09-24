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
        Schema::table('forklift_inspections', function (Blueprint $table) {
            $table->string('forklift_type')->default('fuel');
            $table->string('shift')->nullable();
            $table->integer('shift_hours')->default(8);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('forklift_inspections', function (Blueprint $table) {
            $table->dropColumn('forklift_type');
            $table->dropColumn('shift');
            $table->dropColumn('shift_hours');
        });
    }
};
