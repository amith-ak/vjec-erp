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
        Schema::create('interview_schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('job_id')->constrained()->onDelete('cascade');
            $table->string('interview_mode'); // 'online' or 'offline'
            $table->string('link')->nullable();
            $table->string('location')->nullable();
            $table->integer('duration'); // Duration in minutes
            $table->integer('break_after_candidates')->nullable(); // Break after how many candidates
            $table->integer('break_duration')->nullable(); // Break duration in minutes
            $table->string('status'); // 'scheduled', 'completed', 'canceled'
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('interview_schedules');
    }
};
