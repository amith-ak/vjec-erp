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
        Schema::create('jobs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('designation_id');
            $table->text('description');
            $table->decimal('payscale', 8, 2);
            $table->integer('vacancy_count');
            $table->string('school');
            $table->string('email');
            $table->string('status')->default('active');

            $table->unsignedBigInteger('department_id');

            $table->unsignedBigInteger('employment_status_id');

            $table->unsignedBigInteger('qualifications_id');

            $table->timestamps();

       
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jobs');
    }
};
