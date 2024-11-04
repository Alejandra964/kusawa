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
        Schema::create('inspection_groups', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->integer('company_id')->nullable();
            $table->timestamps();
        });


        Schema::create('inspection_sub_groups', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->foreignId('inspection_group_id')->constrained()->onDelete('cascade');
            $table->timestamps();
        });

        Schema::table('inspection_questions', function (Blueprint $table) {
            $table->integer('group_id')->nullable();
            $table->integer('sub_group_id')->nullable();
        });

        Schema::table('custom_inspection_questions', function (Blueprint $table) {
            $table->integer('group_id')->nullable();
            $table->integer('sub_group_id')->nullable();
        });
        Schema::table('forklift_inspections', function (Blueprint $table) {
            $table->integer('group_id')->nullable();
            $table->integer('sub_group_id')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inspection_groups');
        Schema::dropIfExists('inspection_sub_groups');

        Schema::table('inspection_questions', function (Blueprint $table) {
            $table->dropColumn('group_id');
            $table->dropColumn('sub_group_id');
        });
        Schema::table('custom_inspection_questions', function (Blueprint $table) {
            $table->dropColumn('group_id');
            $table->dropColumn('sub_group_id');
        });

        Schema::table('forklift_inspections', function (Blueprint $table) {
            $table->dropColumn('group_id');
            $table->dropColumn('sub_group_id');
        });
    }
};
