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
        Schema::create('subject_sub_modules', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->id();

            $table->foreignId('subject_module_id')
                ->constrained('subject_modules')
                ->cascadeOnDelete();
            $table->string('sub_module_no', 10);
            $table->string('title', 200);
           
            $table->tinyInteger('status')->unsigned()->default(1);
            $table->timestamps();

            $table->unique(['subject_module_id', 'sub_module_no']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('subject_sub_modules');
    }
};
