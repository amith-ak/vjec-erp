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
        Schema::create('interview_boards', function (Blueprint $table) {
            $table->id(); // Primary key
            $table->unsignedBigInteger('job_id'); // Foreign key to the jobs table
            $table->string('employee_name', 255); // Employee name
            $table->string('employee_designation', 255); // Employee category
            $table->string('employee_type', 255); // Employee type
            $table->string('department', 255); // Department
            $table->string('email', 255);//email
            $table->timestamps(); // Created and Updated timestamps

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('interview_boards');
    }
};
