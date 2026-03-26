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
        Schema::create('degrees', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('qualification_id')->nullable();

            $table->foreign('qualification_id')
                ->references('id')
                ->on('qualifications')
                ->nullOnDelete();
            $table->string('title', 200);
            $table->integer('duration');
            $table->tinyInteger('status');
            $table->tinyInteger('degree_type_flag')
                ->nullable()
                ->comment('0 - specialization, 1 - branches');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('degrees');
    }
};
