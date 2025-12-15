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
        Schema::create('applicant_parent_details', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('admission_enquiry_id');
            $table->foreign('admission_enquiry_id')
                ->references('id')->on('admission_enquirees')
                ->onDelete('cascade');
            $table->string('fatherName')->nullable();    
            $table->string('fatherMobile')->nullable();  
            $table->string('fatherEmail')->nullable(); 
            $table->string('fatherOccup')->nullable();           
            $table->string('motherName')->nullable();   
            $table->string('motherMobile')->nullable();  
            $table->string('motherEmail')->nullable(); 
            $table->string('motherOccup')->nullable(); 
            $table->string('guardName')->nullable();    
            $table->string('guardMobile')->nullable();  
            $table->string('addressComm')->nullable(); 
            $table->string('addressPer')->nullable(); 
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('applicant_parent_details');
    }
};
