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
        Schema::create('department_details', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('department_id')->nullable();
            $table->foreign('department_id')
                ->references('id')->on('departments')
                ->onDelete('cascade');
            $table->string('phone')->nullable(); 
            $table->longText('address')->nullable();    
            $table->longText('vision')->nullable();    
            $table->longText('mission')->nullable(); 
            $table->longText('shortGoals')->nullable();  
            $table->longText('longGoals')->nullable();  
            $table->string('cos')->nullable();    
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('department_details');
    }
};
