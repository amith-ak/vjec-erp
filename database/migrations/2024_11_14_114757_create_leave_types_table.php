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
        Schema::create('leave_types', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->boolean('status');
            $table->integer('allowed_days');
            $table->boolean('isPaid');
            $table->string('code');
            $table->string('employeeCategory');
            // $table->boolean('haveSubCategory');
            $table->boolean('haveSubCategory')->nullable();
            $table->string('sub_category_1')->nullable();
            $table->string('sub_category_2')->nullable();
            $table->foreignId('employee_type_id')->constrained()->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('leave_types');
    }
};
