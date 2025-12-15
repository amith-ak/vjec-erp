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
        Schema::create('applicant_educations', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('admission_enquiry_id');
            $table->foreign('admission_enquiry_id')
                ->references('id')->on('admission_enquirees')
                ->onDelete('cascade');
            $table->unsignedBigInteger('admission_category_id');
            $table->foreign('admission_category_id')
                ->references('id')->on('admission_categories')
                ->onDelete('cascade');  
            $table->string('admission_type');
            $table->string('institution');
            $table->string('university');
            $table->string('registrationNo');
            $table->date('passYear');
            $table->smallInteger('totalMarks');
            $table->smallInteger('acheivedMarks')->nullable();
            $table->tinyInteger('phyMarks')->nullable();
            $table->tinyInteger('chemMarks')->nullable();
            $table->tinyInteger('mathsMarks')->nullable();
            $table->smallInteger('pcm')->nullable();
            $table->decimal('pcmPerc')->nullable();
            $table->decimal('percentage')->nullable();
            $table->string('grade')->nullable();
            $table->string('attend_entrance')->nullable();
            $table->string('exam1')->nullable();
            $table->string('exam2')->nullable();            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('applicant_educations');
    }
};
