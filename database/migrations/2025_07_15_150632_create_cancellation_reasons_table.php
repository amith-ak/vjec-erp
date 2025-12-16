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
        Schema::create('cancellation_reasons', function (Blueprint $table) {
        $table->id();
        $table->foreignId('enquiry_id')->constrained('admission_enquiries')->onDelete('cascade');
        $table->string('reason'); // dropdown selected reason
        $table->text('custom_reason')->nullable(); // optional text if user typed
        $table->foreignId('cancelled_by')->nullable()->constrained('users')->onDelete('set null');
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cancellation_reasons');
    }
};
