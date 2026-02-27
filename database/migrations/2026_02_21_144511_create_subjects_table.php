<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('subjects', function (Blueprint $table) {
            $table->id();

            $table->string('code');
            $table->string('title');
            $table->string('abbreviation')->nullable();
            $table->string('slot')->nullable();

            // Foreign Keys
            $table->foreignId('scheme_id')
                  ->nullable()
                  ->constrained('schemes')
                  ->nullOnDelete();

            $table->foreignId('subject_types_id')
                  ->nullable()
                  ->constrained('subject_types')
                  ->nullOnDelete();

            $table->foreignId('subject_category_id')
                  ->nullable()
                  ->constrained('subject_categories')
                  ->nullOnDelete();

            // Academic Details
            $table->unsignedTinyInteger('credit')->default(0);
            $table->integer('cie')->nullable();
            $table->integer('ese')->nullable();
            $table->unsignedTinyInteger('split')->default(0);
            $table->unsignedTinyInteger('hours')->nullable()->default(0);
            $table->string('syllabus')->nullable();
            
            $table->unsignedTinyInteger('status')->default(1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('subjects');
    }
};
