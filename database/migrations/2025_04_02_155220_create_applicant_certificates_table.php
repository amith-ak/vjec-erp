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
        Schema::create('applicant_certificates', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('admission_enquiry_id');
            $table->foreign('admission_enquiry_id')
                ->references('id')->on('admission_enquirees')
                ->onDelete('cascade'); 
            $table->string('title');
            $table->string('certificate');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('applicant_certificates');
    }
};
