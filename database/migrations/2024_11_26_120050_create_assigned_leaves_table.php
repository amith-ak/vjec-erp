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
        Schema::create('assigned_leaves', function (Blueprint $table) {

           $table->id();

            // Foreign key for leave_category
            $table->foreignId('leave_type_id')->constrained('leave_types')->onDelete('cascade');

            // Foreign key for employment_type
            $table->foreignId('employment_status_id')->constrained('employment_status')->onDelete('cascade');

            // Foreign key for employee_type
            $table->foreignId('employee_type_id')->constrained('employee_types')->onDelete('cascade');

            // Foreign key for department
            $table->foreignId('department_id')->constrained('departments')->onDelete('cascade');

            // Number of days
            $table->integer('number_of_days');

            // Period start and end
            $table->date('period_start');
            $table->date('period_end');

            // Status (tinyInteger to represent active/inactive)
            $table->tinyInteger('status')->default(1); // 0 = Inactive, 1 = Active

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('assigned_leaves');
    }
};
