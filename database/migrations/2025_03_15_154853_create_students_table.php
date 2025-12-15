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
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->string('prefix');  
            $table->string('name');
            $table->string('gender');
            $table->string('photo')->nullable();
            $table->date('dob');
            $table->string('email');
            $table->string('phone');
            $table->string('admissionNo');
            $table->string('unRegistration_No')->nullable();
            $table->date('admissionDate');
            $table->unsignedBigInteger('department_id')->nullable();
            $table->foreign('department_id')
                ->references('id')->on('departments')
                ->onDelete('cascade');
            $table->unsignedBigInteger('course_id')->nullable();
            $table->foreign('course_id')
                ->references('id')->on('courses')
                ->onDelete('cascade');     
           $table->string('academic_batch');
           $table->string('semester');
           $table->string('aadharNo');
           $table->string('passportNo');
           $table->string('religion');
           $table->string('caste')->nullable();
           $table->string('caste_category')->nullable();
           $table->string('economicBackWard')->default('no');
           $table->string('anualIncome')->nullable();
           $table->string('admissionType')->nullable();
           $table->string('admissionCategory')->nullable();
           $table->string('qualification')->nullable();
           $table->string('board')->nullable();
           $table->string('grade')->nullable();
           $table->string('physicsMark')->nullable();
           $table->string('chemistryMark')->nullable();
           $table->string('mathsMark')->nullable();
           $table->string('entranceMark')->nullable();
           $table->string('entranceRank')->nullable();
           $table->string('entranceType')->nullable();
           $table->string('totalMarks')->nullable();
           $table->string('status')->default('active');
           $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};
