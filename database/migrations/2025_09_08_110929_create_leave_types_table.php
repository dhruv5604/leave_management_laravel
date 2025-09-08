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
        Schema::create('leave_types', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // planned, unplanned, floater
            $table->string('description')->nullable();
            $table->integer('annual_limit')->default(0); // Max leaves allowed per year
            $table->integer('apply_before_days')->nullable(); // For planned leaves
            $table->integer('apply_within_days')->nullable(); // For unplanned leaves
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('leave_types');
    }
};
