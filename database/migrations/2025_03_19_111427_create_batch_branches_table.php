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
        Schema::create('batch_branches', function (Blueprint $table) {
            $table->id();

            // Academic Batch
            $table->foreignId('academic_batch_id')
                  ->constrained('academic_batches')
                  ->cascadeOnDelete();

            // Branch
            $table->foreignId('branch_id')
                  ->constrained('branches')
                  ->cascadeOnDelete();

            // New fields
            $table->string('division')->nullable();          // A / B / C
            $table->year('startYear');                       // 2024
            $table->year('endYear');                         // 2028
            $table->integer('sanctionedCount')->default(0);  // intake strength
            $table->tinyInteger('status')->default(1);       // active/inactive

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('batch_branches');
    }
};
