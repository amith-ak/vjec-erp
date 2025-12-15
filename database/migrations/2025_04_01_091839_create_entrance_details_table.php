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
        Schema::create('entrance_details', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('admission_enquiry_id');
            $table->foreign('admission_enquiry_id')
                ->references('id')->on('admission_enquirees')
                ->onDelete('cascade'); 
            $table->string('examType');
            $table->string('applicationNo');
            $table->string('rollNo');
            $table->decimal('physics_session1')->nullable();
            $table->decimal('maths_session1')->nullable();
            $table->decimal('chem_session1')->nullable();
            $table->decimal('physics_session2')->nullable();
            $table->decimal('maths_session2')->nullable();
            $table->decimal('chem_session2')->nullable();
            $table->decimal('physics_final')->nullable();
            $table->decimal('maths_final')->nullable();
            $table->decimal('chem_final')->nullable();
            $table->decimal('session1_percentile')->nullable();
            $table->decimal('session2_percentile')->nullable();
            $table->decimal('total_percentile')->nullable();
            $table->decimal('nta_score')->nullable();
            $table->decimal('normalized_score')->nullable();
            $table->decimal('keam_percentile')->nullable();
            $table->integer('rank')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('entrance_details');
    }
};
