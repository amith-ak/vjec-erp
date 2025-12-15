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
        Schema::create('publications', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('candidate_id')->nullable();
            $table->foreign('candidate_id')
                ->references('id')->on('candidates')
                ->onDelete('cascade');
            $table->unsignedBigInteger('employee_id')->nullable();
            $table->foreign('employee_id')
                ->references('id')->on('users')
                ->onDelete('cascade');
           
            $table->string('title');  
            $table->string('type'); 
            $table->string('indexing');     
            $table->string('scopus_link')->nullable();    
            $table->string('scholar_link')->nullable();    
            $table->string('year')->nullable();  
            $table->tinyInteger('status');  
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('publications');
    }
};
