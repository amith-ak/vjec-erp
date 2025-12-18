<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('request_approvals', function (Blueprint $table) {
            $table->id();
            $table->morphs('approvable'); // material_request or purchase_request
            $table->unsignedBigInteger('approver_id'); // user id
            $table->enum('role', ['service_head','hod','principal','bursar','stock_manager']);
            $table->enum('status', ['pending','approved','rejected'])->default('pending');
            $table->text('remarks')->nullable();
            $table->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('request_approvals');
    }
};
