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
        Schema::create('group_sessions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('group_title_id')->nullable();
            $table->foreign('group_title_id')
                ->references('id')->on('leave_set_titles')
                ->onDelete('cascade'); 
            $table->unsignedBigInteger('session_id')->nullable();
            $table->foreign('session_id')
                ->references('id')->on('work_sessions')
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
        Schema::dropIfExists('group_sessions');
    }
};
