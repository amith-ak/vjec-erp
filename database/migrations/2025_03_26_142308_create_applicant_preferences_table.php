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
        Schema::create('applicant_preferences', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('admission_enquiry_id');
            $table->foreign('admission_enquiry_id')
                ->references('id')->on('admission_enquirees')
                ->onDelete('cascade');
            $table->unsignedBigInteger('admission_category_id');
            $table->foreign('admission_category_id')
                ->references('id')->on('admission_categories')
                ->onDelete('cascade');  
            $table->string('course'); 
            $table->unsignedBigInteger('option1');
            $table->foreign('option1')
                ->references('id')->on('branches')
                ->onDelete('cascade');  
            $table->unsignedBigInteger('option2')->nullable();
            $table->foreign('option2')
                ->references('id')->on('branches')
                ->onDelete('cascade');  
            $table->unsignedBigInteger('option3')->nullable();
            $table->foreign('option3')
                ->references('id')->on('branches')
                ->onDelete('cascade');      
            $table->unsignedBigInteger('option4')->nullable();
            $table->foreign('option4')
                ->references('id')->on('branches')
                ->onDelete('cascade');  
            $table->unsignedBigInteger('option5')->nullable();
            $table->foreign('option5')
                ->references('id')->on('branches')
                ->onDelete('cascade');  
            $table->unsignedBigInteger('option6')->nullable();
            $table->foreign('option6')
                ->references('id')->on('branches')
                ->onDelete('cascade');  
            $table->unsignedBigInteger('option7')->nullable();
            $table->foreign('option7')
                ->references('id')->on('branches')
                ->onDelete('cascade');  
            $table->unsignedBigInteger('option8')->nullable();
            $table->foreign('option8')
                ->references('id')->on('branches')
                ->onDelete('cascade');
            $table->unsignedBigInteger('option9')->nullable();
            $table->foreign('option9')
                ->references('id')->on('branches')
                ->onDelete('cascade');     
            $table->unsignedBigInteger('option10')->nullable();
            $table->foreign('option10')
                ->references('id')->on('branches')
                ->onDelete('cascade');           
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('applicant_preferences');
    }
};
