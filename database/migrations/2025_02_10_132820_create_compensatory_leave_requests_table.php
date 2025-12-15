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
        Schema::create('compensatory_leave_requests', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('employee_id')->nullable();
            $table->foreign('employee_id')
                ->references('id')->on('employees')
                ->onDelete('cascade');
            $table->unsignedBigInteger('leaveApprover1')->nullable();
            $table->foreign('leaveApprover1')
                ->references('id')->on('leave_approvers')
                ->onDelete('cascade');
            $table->unsignedBigInteger('leaveApprover2')->nullable();
            $table->foreign('leaveApprover2')
                ->references('id')->on('leave_approvers')
                ->onDelete('cascade');
            $table->date('workedDate');   
            $table->string('workedTitle')->nullable(); 
            $table->string('workedDuration');   
            $table->unsignedBigInteger('assigned_Person')->nullable();
            $table->foreign('assigned_Person')
                ->references('id')->on('employees')
                ->onDelete('cascade'); 
            $table->string('leaveApprover1_status');  
            $table->string('leaveApprover2_status')->nullable();
            $table->date('appliedDate');  
            $table->string('leaveApprover1_date');  
            $table->string('leaveApprover2_date')->nullable(); 
            $table->tinyInteger('status')->nullable();   
            $table->date('expiryDate')->nullable(); 
            $table->longText('remarks');  
            $table->string('document'); 
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('compensatory_leave_requests');
    }
};
