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
        Schema::create('branch_semester_subjects', function (Blueprint $table) {
            $table->id();

            $table->foreignId('branch_semester_id')
                  ->constrained('batch_branch_semesters')
                  ->cascadeOnDelete();

            $table->foreignId('subject_id')
                    ->nullable()
                    ->constrained('subjects')
                    ->nullOnDelete();

            $table->tinyInteger('consecutive_hours')
                ->default(1)
                ->nullable();

            $table->tinyInteger('status')->default(1);

            $table->timestamps();

            $table->unique(
                ['branch_semester_id', 'subject_id'],
                'bss_branch_semester_subject_unique'
            );
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('branch_semester_subjects');
    }
};
