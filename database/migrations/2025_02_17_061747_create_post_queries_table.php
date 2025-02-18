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
        Schema::create('post_queries', function (Blueprint $table) {
            $table->id();
            $table->integer('company_id')->nullable();
            $table->integer('operator_id')->nullable();
            $table->string('title')->nullable();
            $table->text('description')->nullable();
            $table->integer('check')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('post_queries');
    }
};
