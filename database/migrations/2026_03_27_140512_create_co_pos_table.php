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
        Schema::create('co_pos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cos_id')->constrained('course_outcomes')->cascadeOnDelete()->nullable();
            $table->foreignId('pos_id')->constrained('program_outcomes')->cascadeOnDelete()->nullable();
            $table->foreignId('peo_pso_id')->constrained('branch_outcomes')->cascadeOnDelete()->nullable();
            $table->foreignId('correlation_id')->constrained('correlations')->cascadeOnDelete()->nullable();
            $table->text('outcome')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('co_pos');
    }
};
