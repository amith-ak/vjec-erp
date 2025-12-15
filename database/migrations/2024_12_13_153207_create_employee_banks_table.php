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
        Schema::create('employee_banks', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('employee_id')->nullable();
            $table->foreign('employee_id')
                ->references('id')->on('employees')
                ->onDelete('cascade');
            $table->string('bankName')->nullable(); 
            $table->string('branch')->nullable();  
            $table->string('ifscCode')->nullable(); 
            $table->string('accountNo')->nullable();
            $table->string('panCard')->nullable();   
            $table->string('panNo')->nullable(); 
            $table->string('aadharCard')->nullable();   
            $table->string('aadharNo')->nullable();   
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employee_banks');
    }
};
