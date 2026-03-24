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
        Schema::create('question_banks', function (Blueprint $table) {
            $table->id();

            $table->foreignId('parent_id')
                ->nullable()
                ->constrained('question_banks')
                ->nullOnDelete();

            // Foreign Keys
            $table->foreignId('subject_id')
                ->constrained('subjects')
                ->cascadeOnDelete();

            $table->foreignId('subject_sub_modules_id')
                ->nullable()
                ->constrained('subject_sub_modules')
                ->nullOnDelete();

            $table->foreignId('co_id')
                ->nullable()
                ->constrained('course_outcomes')
                ->nullOnDelete();

            $table->foreignId('bloom_level_id')
                ->nullable()
                ->constrained('bloom_levels')
                ->nullOnDelete();

            // Question Data
            $table->longText('question');

            $table->unsignedTinyInteger('mark')->nullable();
            $table->unsignedTinyInteger('difficulty_level')->nullable();
            $table->unsignedTinyInteger('type')
                ->nullable()
                ->comment('descriptive/MCQ/numerical/diagramBased');
            $table->unsignedTinyInteger('have_diagram')->nullable();

            

            $table->unsignedTinyInteger('usage_count')->default(0);

            $table->dateTime('last_used_at')->nullable();

            $table->tinyInteger('status')->default(1);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('question_banks');
    }
};
