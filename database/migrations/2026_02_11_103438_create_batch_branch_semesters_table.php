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
        Schema::create('batch_branch_semesters', function (Blueprint $table) {
            $table->id();

            // Batch Branch
            $table->foreignId('batch_branch_id')
                  ->constrained('batch_branches')
                  ->cascadeOnDelete();

            // Semester
            $table->foreignId('semester_id')
                  ->constrained('semesters')
                  ->cascadeOnDelete();

            // Semester duration
            $table->date('fromDate');
            $table->date('toDate');

            // Status
            $table->tinyInteger('status')->default(1);

            $table->timestamps();

            // Prevent duplicate semester mapping
            $table->unique(
                ['batch_branch_id', 'semester_id'],
                'unique_batch_branch_semester'
            );
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('batch_branch_semesters');
    }
};
