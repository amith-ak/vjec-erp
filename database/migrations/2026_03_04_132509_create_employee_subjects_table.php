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
        Schema::create('employee_subjects', function (Blueprint $table) {
            $table->id();

            $table->foreignId('branch_semester_subject_id')
                  ->constrained('branch_semester_subjects')
                  ->cascadeOnDelete();

            $table->foreignId('employee_id')
                  ->constrained('employees')
                  ->cascadeOnDelete();

            $table->foreignId('academic_batch_id')
                  ->nullable()
                  ->constrained('academic_batches')
                  ->cascadeOnDelete();

            $table->tinyInteger('status')->default(1);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employee_subjects');
    }
};
