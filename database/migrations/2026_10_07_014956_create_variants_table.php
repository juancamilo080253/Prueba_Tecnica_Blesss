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
        Schema::create('variants', function (Blueprint $table) { //Product_Size
            $table->id();
            $table->foreignId('product_id')->constrained('products')->cascadeOnDelete(); //cuando elimines un producto, también se eliminen automáticamente sus variantes.
            $table->foreignId('size_id')->constrained('sizes');
            $table->foreignId('color_id')->nullable()->constrained('colors');
            // $table->string('sku')->unique();
            $table->string('image_path')->nullable();
            $table->unsignedInteger('stock')->default(0); //integer sin signo evitar negativos
            $table->timestamps();

            // Garantiza que un producto no tenga la misma talla repetida dos veces en la tabla
            $table->unique(['product_id', 'size_id', 'color_id'], 'unique_product_size_color');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inventories');
    }
};
