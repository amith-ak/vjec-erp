<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('batch_branches', function (Blueprint $table) {
            $table->id();

            // Foreign keys
            $table->foreignId('academic_batch_id')
                  ->constrained('academic_batches')
                  ->cascadeOnDelete();

            $table->foreignId('branch_id')
                  ->constrained('branches')
                  ->cascadeOnDelete();

            // Fields
            $table->string('division')->default('A');          
            $table->year('startYear');                     
            $table->year('endYear');                       
            $table->integer('sanctionedCount')->default(0); 
            $table->tinyInteger('status')->default(1);       

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('batch_branches');
    }
};
?>