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
        Schema::create('branch_subjects', function (Blueprint $table) {
            $table->id();

            $table->foreignId('subject_id')
                  ->constrained('subjects')
                  ->cascadeOnDelete();

            $table->foreignId('batch_branch_semester_id')
                  ->constrained('batch_branch_semesters')
                  ->cascadeOnDelete();
            $table->string('subjectCode');
            $table->boolean('is_elective')->default(false);

            $table->unsignedTinyInteger('tutorialHours')->default(0);
            $table->unsignedTinyInteger('hours')->default(0);
            $table->decimal('credits', 4, 1)->default(0);

            $table->unsignedSmallInteger('sessionalmarks')->default(0);
            $table->unsignedSmallInteger('universitymark')->default(0);

            $table->boolean('split')->default(false);
            $table->enum('slot', ['A', 'B', 'C', 'D'])->nullable();

            $table->text('descriptions')->nullable();
            $table->string('syllabus')->nullable();

            $table->tinyInteger('status')->default(1);

            $table->timestamps();

            $table->unique(
                ['batch_branch_semester_id', 'subject_id'],
                'unique_branch_semester_subject'
            );
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('branch_subjects');
    }
};
