<?php



use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    public function up(): void
    {
        Schema::create('items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('asset_type_id')->constrained()->onDelete('cascade');
            $table->foreignId('category_id')->constrained()->onDelete('cascade');
            $table->foreignId('sub_category_id')->constrained('subcategories')->onDelete('cascade');
            $table->foreignId('brand_id')->nullable();
            $table->string('item_name');
            $table->string('item_code')->nullable();
            $table->text('description')->nullable();
            $table->foreignId('measurement_id')->constrained()->onDelete('cascade');
            $table->foreignId('tax_id')->nullable()->constrained('tax_titles')->onDelete('set null');
            $table->foreignId('supplier_id')->nullable()->constrained('suppliers')->onDelete('set null');
            $table->integer('minimum_level')->nullable();
            $table->integer('current_stock_count')->nullable();
            $table->integer('total_stock_count')->nullable();
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->foreignId('rack_id')->nullable()->constrained()->onDelete('set null');
            $table->string('model_no')->nullable();
            $table->foreignId('bin_id')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('items');
    }
};

