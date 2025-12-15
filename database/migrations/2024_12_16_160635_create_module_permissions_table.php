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
        Schema::create('module_permissions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('role_id')->nullable();
            $table->foreign('role_id')
                ->references('id')->on('roles')
                ->onDelete('cascade');
            $table->unsignedBigInteger('module_id')->nullable();
            $table->foreign('module_id')
                ->references('id')->on('modules')
                ->onDelete('cascade');   
            $table->string('read')->nullable();
            $table->string('write')->nullable();
            $table->string('edit')->nullable(); 
            $table->string('delete')->nullable();
            $table->string('assign')->nullable();
            $table->tinyInteger('status')->nullable();           
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('module_permissions');
    }
};
