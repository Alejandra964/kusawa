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
        Schema::create('forklift_usages', function (Blueprint $table) {
            $table->id();
            $table->integer('forklift_id');
            $table->json('operator_ids');  
            $table->json('warehouse_ids');  
            $table->decimal('working_hours', 8, 2)->default(0);
            $table->decimal('displacement_hours', 8, 2)->default(0);
            $table->decimal('potential_utilization', 8, 2)->default(0);
            $table->integer('inspection_count')->default(0);
            $table->integer('impact_count')->default(0);
            $table->integer('idling_count')->default(0);
            $table->integer('overspeed_count')->default(0);
            $table->integer('harsh_braking_count')->default(0);
            $table->integer('harsh_cornering_count')->default(0);
            $table->integer('excessive_acceleration_count')->default(0);
            $table->integer('geofence_exit_count')->default(0);
            $table->integer('ignition_contact_count')->default(0);
            $table->decimal('productivity', 8, 2)->default(0);
            $table->integer('corrective_maintenance_count')->default(0);
            $table->integer('preventive_maintenance_count')->default(0);
            $table->integer('general_maintenance_count')->default(0);
            $table->timestamps();
        });

        Schema::create('warehouse_usages', function (Blueprint $table) {
            $table->id();
            $table->integer('warehouse_id');
            $table->json('forklift_ids');  
            $table->json('operator_ids');  
            $table->decimal('working_hours', 8, 2)->default(0);
            $table->decimal('displacement_hours', 8, 2)->default(0);
            $table->decimal('potential_utilization', 8, 2)->default(0);
            $table->integer('inspection_count')->default(0);
            $table->integer('impact_count')->default(0);
            $table->integer('idling_count')->default(0);
            $table->integer('overspeed_count')->default(0);
            $table->integer('harsh_braking_count')->default(0);
            $table->integer('harsh_cornering_count')->default(0);
            $table->integer('excessive_acceleration_count')->default(0);
            $table->integer('geofence_exit_count')->default(0);
            $table->integer('ignition_contact_count')->default(0);
            $table->decimal('productivity', 8, 2)->default(0);
            $table->timestamps();
        });

        Schema::create('operator_usages', function (Blueprint $table) {
            $table->id();
            $table->integer('operator_id');
            $table->json('forklift_ids');  
            $table->json('warehouse_ids');  
            $table->decimal('working_hours', 8, 2)->default(0);
            $table->decimal('displacement_hours', 8, 2)->default(0);
            $table->decimal('potential_utilization', 8, 2)->default(0);
            $table->integer('inspection_count')->default(0);
            $table->integer('impact_count')->default(0);    
            $table->integer('idling_count')->default(0);
            $table->integer('overspeed_count')->default(0);
            $table->integer('harsh_braking_count')->default(0);
            $table->integer('harsh_cornering_count')->default(0);
            $table->integer('excessive_acceleration_count')->default(0);
            $table->integer('geofence_exit_count')->default(0);
            $table->integer('ignition_contact_count')->default(0);
            $table->decimal('productivity', 8, 2)->default(0);
            $table->timestamps();
        });

        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->integer('forklift_id');
            $table->integer('operator_id');
            $table->integer('warehouse_id');
            $table->string('event_type');  
            $table->timestamp('event_time');  
            $table->text('event');  
            $table->text('position');  
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('forklift_usages');
        Schema::dropIfExists('warehouse_usages');
        Schema::dropIfExists('operator_usages');
        Schema::dropIfExists('events');
    }
};
