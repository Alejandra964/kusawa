\
0]]'<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('maintenances', function (Blueprint $table) {
            $table->string('hour_meter')->nullable();
            $table->string('reason')->nullable();
            $table->string('workplace')->nullable();
            $table->string('start_time')->nullable();
            $table->string('end_time')->nullable();
            $table->string('effective_work_hour')->nullable();
            $table->string('operational_eq')->nullable();
            $table->string('maintenance_company')->nullable();
            $table->string('technician')->nullable();
            $table->string('performed_repair')->nullable();
            $table->string('spare_part')->nullable();
            $table->string('required_repair')->nullable();
            $table->string('last_required_repair')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('maintenances', function (Blueprint $table) {
            $table->dropColumn('hour_meter');
            $table->dropColumn('reason');
            $table->dropColumn('workplace');
            $table->dropColumn('start_time');
            $table->dropColumn('end_time');
            $table->dropColumn('effective_work_hour');
            $table->dropColumn('operational_eq');
            $table->dropColumn('maintenance_company');
            $table->dropColumn('technician');
            $table->dropColumn('performed_repair');
            $table->dropColumn('spare_part');
            $table->dropColumn('required_repair');
            $table->dropColumn('last_required_repair');
        });
    }
};
