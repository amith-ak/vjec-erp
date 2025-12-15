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
        Schema::create('candidate_interview_schedules', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('schedule_id');
            $table->unsignedBigInteger('job_id');
            $table->string('candidate_name');
            $table->unsignedBigInteger('candidate_id');
            $table->date('interview_date')->nullable();
            $table->time('interview_time')->nullable();
            $table->integer('duration');
            $table->enum('status', ['scheduled', 'completed', 'canceled','unscheduled']);
            $table->enum('mode', ['online', 'offline']);
            $table->string('location')->nullable();
            $table->text('remarks')->nullable();
            $table->string('phone');
            $table->string('link')->nullable();
            $table->enum('email_status', ['not_sent', 'sent', 'failed'])->default('not_sent');
            $table->timestamps();

            $table->foreign('schedule_id')->references('id')->on('interview_schedules')->onDelete('cascade');
            $table->foreign('job_id')->references('id')->on('jobs')->onDelete('cascade');
            $table->foreign('candidate_id')->references('id')->on('candidates')->onDelete('cascade');
      

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('candidate_interview_schedules');
    }
};
