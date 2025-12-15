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
        Schema::create('payscales', function (Blueprint $table)
        {
            $table->id();           
            $table->unsignedBigInteger('gradeId')->nullable();
            $table->string('title')->nullable();
            $table->foreign('gradeId')
                ->references('id')->on('grades')
                ->onDelete('cascade');          
            $table->string('payFrequency')->nullable();
            $table->string('incrementPeriod')->nullable();
            $table->string('incrementAmount')->nullable();
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payscales');
    }
};
