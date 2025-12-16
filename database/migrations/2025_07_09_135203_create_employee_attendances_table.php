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
        Schema::create('employee_attendances', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('employee_id');
            $table->date('date');
            $table->time('in_time')->nullable();
            $table->time('out_time')->nullable();
            $table->string('attendance_mode')->nullable()->comment('punch, manual, etc.');

            $table->integer('late_punchin')->nullable();
            $table->integer('early_punchout')->nullable();

            $table->integer('break_minutes')->nullable();
            $table->integer('total_minutes')->nullable();
            $table->integer('expected_minutes')->nullable();
            $table->integer('overtime_minutes')->nullable();
            $table->integer('undertime_minutes')->nullable(); // ✅ Newly added
            $table->text('remarks')->nullable();
            $table->string('status')->nullable();

            $table->timestamps();

            $table->foreign('employee_id')->references('id')->on('employees')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employee_attendances');
    }
};
