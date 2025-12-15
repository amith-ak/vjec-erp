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
        Schema::create('leaves', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('employee_id')->nullable();
            $table->foreign('employee_id')
                ->references('id')->on('employees')
                ->onDelete('cascade');
            $table->unsignedBigInteger('leaveType_id')->nullable();
            $table->foreign('leaveType_id')
                ->references('id')->on('leave_types')
                ->onDelete('cascade'); 
            $table->string('leaveSubCategory')->nullable();      
            $table->date('fromDate')->nullable(); 
            $table->date('toDate')->nullable();    
            $table->integer('leaveCount')->nullable(); 
            $table->longText('reason')->nullable(); 
            $table->string('session')->nullable(); 
            $table->time('session_fromTime')->nullable();   
            $table->time('session_endTime')->nullable(); 
            $table->string('startSession')->nullable();  
            $table->string('endSession')->nullable();  
            $table->tinyInteger('status')->nullable(); 
            $table->string('leaveApprover1_status');  
            $table->string('leaveApprover2_status')->nullable(); 
            $table->string('leaveApprover3_status')->nullable();  
            $table->date('appliedDate');  
            $table->string('leaveApprover1_date');  
            $table->string('leaveApprover2_date')->nullable(); 
            $table->string('leaveApprover3_date')->nullable();                      
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('leaves');
    }
};
