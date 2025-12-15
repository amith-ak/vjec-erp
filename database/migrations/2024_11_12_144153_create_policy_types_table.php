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
        Schema::create('policy_types', function (Blueprint $table) {
            $table->id(); // Auto-incrementing ID
            $table->string('title'); // Column for title
            $table->enum('status', ['active', 'inactive'])->default('active'); // Column for status
            $table->timestamps(); // created_at and updated_at columns

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('policy_types');
    }
};
