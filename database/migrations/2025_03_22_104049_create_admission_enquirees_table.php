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
        Schema::create('admission_enquirees', function (Blueprint $table) {
            $table->id();
            $table->string('applicantId');
            $table->string('name');
            $table->string('email');
            $table->string('mobile');
            $table->string('gender');          
            $table->string('admissionFor');
            $table->string('religion');
            $table->string('caste'); 
            $table->string('casteCategory')->nullable(); 
            $table->string('state_dominicle')->nullable(); 
            $table->string('aadharNo')->nullable();
            $table->string('bloodGroup')->nullable(); 
            $table->string('applicationStatus'); 
            $table->string('admissionStatus'); 
            $table->longText('address_res'); 
            $table->unsignedBigInteger('branchId')->nullable();
            $table->foreign('branchId')
                ->references('id')->on('branches')
                ->onDelete('cascade');
                $table->unsignedBigInteger('cancellation_reason_id')->nullable();
            $table->foreign('cancellation_reason_id')
                ->references('id')->on('cancellation_reasons')
                ->onDelete('cascade');
                
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('admission_enquirees');
    }
};
