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
        Schema::create('academic_modules', function (Blueprint $table) {
            $table->id();

            $table->foreignId('branch_subject_id')
                  ->constrained('branch_subjects')
                  ->cascadeOnDelete();

            $table->string('moduleName');     
            $table->string('title');         
            $table->text('cos')->nullable();  

            $table->tinyInteger('status')->default(1);

            $table->timestamps();

            // Prevent duplicate module names per subject
            $table->unique(
                ['branch_subject_id', 'moduleName'],
                'unique_branch_subject_module'
            );
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('academic_modules');
    }
};
