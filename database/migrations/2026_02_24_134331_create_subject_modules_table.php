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
        Schema::create('subject_modules', function (Blueprint $table) {
            $table->id();

            // Foreign Key
            $table->foreignId('subject_id')
                ->constrained('subjects')
                ->cascadeOnDelete();

            $table->unsignedTinyInteger('module_no');
            $table->string('title', 200);
            $table->longText('content')->nullable();
            $table->longText('resource')->nullable();
            $table->string('assessmentMethod')->nullable();
            $table->unsignedBigInteger('bloom_level_id')->nullable();
            $table->foreign('bloom_level_id')
                ->references('id')
                ->on('bloom_levels')
                ->onDelete('cascade');
            $table->integer('hours')->nullable();
            $table->unsignedTinyInteger('status')->default(1);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('subject_modules');
    }
};
