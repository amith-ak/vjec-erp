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
        Schema::create('long_leaves', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('employee_id')->nullable();
            $table->foreign('employee_id')
                ->references('id')->on('employees')
                ->onDelete('cascade');
            $table->unsignedBigInteger('user_id')->nullable();
            $table->foreign('user_id')
                ->references('id')->on('users')
                ->onDelete('cascade');
            $table->string('leaveType');
            $table->longText('reason');
            $table->date('fromDate');
            $table->date('toDate');
            $table->date('appliedDate');
            $table->integer('leaveCount')->nullable(); 
            $table->string('leaveStatus')->default('pending');
            $table->string('approver1_status')->default('pending');
            $table->string('approver2_status')->default('pending');
            $table->string('approver3_status')->default('pending');
            $table->date('approver1_date');
            $table->date('approver2_date');
            $table->date('approver3_date');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('long_leaves');
    }
};
