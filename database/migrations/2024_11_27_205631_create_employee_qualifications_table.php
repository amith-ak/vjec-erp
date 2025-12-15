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
        Schema::create('employee_qualifications', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('employee_id')->nullable();
            $table->foreign('employee_id')
                ->references('id')->on('employees')
                ->onDelete('cascade');
            $table->unsignedBigInteger('qualification_id')->nullable();
            $table->foreign('qualification_id')
                ->references('id')->on('qualifications')
                ->onDelete('cascade');
            $table->unsignedBigInteger('degree_id')->nullable();
            $table->foreign('degree_id')
                ->references('id')->on('degrees')
                ->onDelete('cascade');
            $table->string('stream')->nullable();
            $table->string('institution')->nullable();
            $table->string('university')->nullable();
            $table->string('registrationYear')->nullable();
            $table->string('yearOfPassing')->nullable();
            $table->longText('remarks')->nullable();
            $table->integer('priority')->nullable();
            $table->string('certificate')->nullable();
            $table->string('grade')->nullable();
            $table->string('percentage')->nullable();
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employee_qualifications');
    }
};
