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
        Schema::create('holiday_sets', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('group_title_id')->nullable();
            $table->foreign('group_title_id')
                ->references('id')->on('leave_set_titles')
                ->onDelete('cascade');
            $table->unsignedBigInteger('holiday_id')->nullable();
            $table->foreign('holiday_id')
                ->references('id')->on('holidays')
                ->onDelete('cascade');
            $table->tinyInteger('status')->default(1); 
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('holiday_sets');
    }
};
