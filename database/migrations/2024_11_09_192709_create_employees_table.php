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
            $table->string('prefix');  
            $table->string('firstName');
            $table->string('middleName')->nullable();
            $table->string('lastName');
            $table->date('dob');
            $table->date('email');
            $table->string('phone');  
            $table->string('gender'); 
            $table->string('parish'); 
            $table->string('diocese');  
            $table->string('addressLine1');
            $table->string('addressLine2')->nullable();
            $table->string('city')->nullable();
            $table->string('state')->nullable();
            $table->string('zipcode')->nullable();
            $table->string('KTU_id')->nullable();
            $table->unsignedBigInteger('employeeType_id')->nullable();
            $table->foreign('employeeType_id')
                ->references('id')->on('employee_types')
                ->onDelete('cascade');
            $table->unsignedBigInteger('user_id')->nullable();
            $table->foreign('user_id')
                ->references('id')->on('users')
                ->onDelete('cascade');   
            $table->unsignedBigInteger('department_id')->nullable();
            $table->foreign('department_id')
                ->references('id')->on('departments')
                ->onDelete('cascade');   
           
            $table->unsignedBigInteger('designation_id')->nullable();
            $table->foreign('designation_id')
                ->references('id')->on('designations')
                ->onDelete('cascade');
            $table->date('joinedDate')->nullable(); 
            $table->date('endOfProbation')->nullable(); 
            $table->string('supervisor')->nullable();                        
            $table->string('is_leaveApprover')->nullable(); 
            $table->string('is_wfh_approved')->nullable(); 
            $table->string('is_device_added')->nullable(); 
            $table->string('image')->nullable(); 
            $table->unsignedBigInteger('emplymentStatus_id')->nullable();
            $table->foreign('emplymentStatus_id')
                ->references('id')->on('employment_status')
                ->onDelete('cascade');
            $table->unsignedBigInteger('payscale_id')->nullable();
            $table->foreign('payscale_id')
                ->references('id')->on('payscales')
                ->onDelete('cascade');
            $table->unsignedBigInteger('branch_id')->nullable();
            $table->foreign('branch_id')
                ->references('id')->on('branches')
                ->onDelete('cascade');
            $table->unsignedBigInteger('alliedBranch_id')->nullable();
            $table->foreign('alliedBranch_id')
                ->references('id')->on('allied_branches')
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
