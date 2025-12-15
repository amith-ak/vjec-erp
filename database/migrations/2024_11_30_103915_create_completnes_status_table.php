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
        Schema::create('completnes_status', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('employee_id')->nullable();
            $table->foreign('employee_id')
                ->references('id')->on('employees')
                ->onDelete('cascade');
            $table->tinyInteger('personalStatus')->default(0);
            $table->tinyInteger('qualificationStatus')->default(0);
            $table->tinyInteger('experienceStatus')->default(0);
            $table->tinyInteger('publicationStatus')->default(0);
            $table->tinyInteger('subjectsStatus')->default(0);
             
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('completnes_status');
    }
};
