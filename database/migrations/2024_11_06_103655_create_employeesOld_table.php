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
        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('userId')->nullable();
            $table->foreign('userId')
                ->references('id')->on('users')
                ->onDelete('cascade');
            $table->unsignedBigInteger('employeeTypeId')->nullable();
            $table->foreign('employeeTypeId')
                ->references('id')->on('employee_types')
                ->onDelete('cascade');
            $table->unsignedBigInteger('departmentId')->nullable();
            $table->foreign('departmentId')
                ->references('id')->on('departments')
                ->onDelete('cascade');
            $table->unsignedBigInteger('designationId')->nullable();
            $table->foreign('designationId')
                ->references('id')->on('designations')
                ->onDelete('cascade');
            $table->date('joinedDate');
            $table->date('endOfProbation');
            $table->unsignedBigInteger('reportingManager')->nullable();
            $table->foreign('reportingManager')
                ->references('id')->on('employees')
                ->onDelete('cascade');
            $table->string('is_leaveApprover')->nullable();
            $table->string('is_device_added')->nullable();
            $table->unsignedBigInteger('employmentStatus')->nullable();
            $table->foreign('employmentStatus')
                ->references('id')->on('employment_status')
                ->onDelete('cascade');
            $table->unsignedBigInteger('payscaleId')->nullable();
            $table->foreign('payscaleId')
                ->references('id')->on('payscales')
                ->onDelete('cascade');
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};
