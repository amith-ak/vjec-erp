<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('request_types', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // e.g., Stationary, Electrical, Computer Parts
            $table->boolean('has_service_head')->default(false); 
            $table->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('request_types');
    }
};
