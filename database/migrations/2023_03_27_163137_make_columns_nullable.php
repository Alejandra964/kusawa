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
            $table->string('name')->nullable()->change();
            $table->string('phone')->nullable()->change();
            $table->string('address')->nullable()->change();
         });  

         Schema::table('companies', function (Blueprint $table) {
            $table->string('name')->nullable()->change();
            $table->string('contact_no')->nullable()->change();
            $table->string('email')->nullable()->change();
            $table->string('address')->nullable()->change();
        });

        Schema::table('warehouses', function (Blueprint $table) {
            $table->integer('company_id')->nullable()->change();
            $table->string('name')->nullable()->change();
            $table->integer('geofence_id')->nullable()->change();
            $table->text('geofence')->nullable()->change();
        });


        Schema::table('devices', function (Blueprint $table) {
            $table->string('name')->nullable()->change();
            $table->string('device_contact')->nullable()->change();
            $table->string('unique_identifier')->nullable()->change();
            $table->string('tc_device_id')->nullable()->change();
        });




    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
