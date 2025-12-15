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
        Schema::create('leave_sets', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('leave_set_title_id')->nullable();
            $table->foreign('leave_set_title_id')
                ->references('id')->on('leave_set_titles')
                ->onDelete('cascade');
            $table->unsignedBigInteger('leave_category_id')->nullable();
            $table->foreign('leave_category_id')
                ->references('id')->on('leave_types')
                ->onDelete('cascade');
            $table->integer('count');
            $table->integer('minCount')->nullable();
            $table->integer('maxCount')->nullable();
            $table->integer('durationCount')->nullable();
            $table->date('period_start');
            $table->date('period_end');           
            $table->tinyInteger('status')->default(1); // 0 = Inactive, 1 = Active
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('leave_sets');
    }
};
