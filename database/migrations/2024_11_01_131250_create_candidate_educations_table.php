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
        Schema::create('candidate_educations', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('candidate_id')->nullable();
            $table->foreign('candidate_id')
                ->references('id')->on('candidates')
                ->onDelete('cascade');
            $table->string('institution');
            $table->string('university');          
            $table->date('start_date');
            $table->string('grade');
            $table->date('complete_date');
            $table->string('year_of_passing');
            $table->string('subject');
            $table->string('certificate');        
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('candidate_educations');
    }
};
