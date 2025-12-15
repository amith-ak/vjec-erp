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
        Schema::create('leave_approvers', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('employee_id')->nullable();
            $table->foreign('employee_id')
                ->references('id')->on('employees')
                ->onDelete('cascade');
            $table->unsignedBigInteger('leaveApprover1');
            $table->foreign('leaveApprover1')
                ->references('id')->on('users')
                ->onDelete('cascade');  
            $table->unsignedBigInteger('leaveApprover2')->nullable();
            $table->foreign('leaveApprover2')
                ->references('id')->on('users')
                ->onDelete('cascade');   
           $table->unsignedBigInteger('leaveApprover3')->nullable();
            $table->foreign('leaveApprover3')
                ->references('id')->on('users')
                ->onDelete('cascade');    
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('leave_approvers');
    }
};
