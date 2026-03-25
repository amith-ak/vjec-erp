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
        Schema::create('module_cos', function (Blueprint $table) {
            $table->id();

            $table->foreignId('module_id')
                ->constrained('subject_modules')
                ->cascadeOnDelete();

            $table->foreignId('course_outcome_id')
                ->constrained('course_outcomes')
                ->cascadeOnDelete();

            $table->integer('weightage')->nullable();
            $table->boolean('status')->default(1);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('module_cos');
    }
};
