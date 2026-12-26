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
        Schema::create('products', function (Blueprint $t) {
        $t->id();
        $t->string('barcode')->unique();
        $t->string('name');
        $t->decimal('price', 10, 2);
        $t->integer('stock')->default(0);
        $t->boolean('allow_oversell')->default(false);
        $t->timestamps();
    });
    Schema::create('sales', function (Blueprint $t) {
        $t->id();
        $t->decimal('total', 12, 2)->default(0);
        $t->timestamps();
    });
    Schema::create('sale_items', function (Blueprint $t) {
        $t->id();
        $t->foreignId('sale_id')->constrained();
        $t->foreignId('product_id')->constrained();
        $t->integer('qty');
        $t->integer('returned_qty')->default(0);
        $t->decimal('price', 10, 2);
        $t->timestamps();
    });
    Schema::create('stock_movements', function (Blueprint $t) {
        $t->id();
        $t->foreignId('product_id')->constrained();
        $t->string('type'); // stock_in, sale, return
        $t->integer('qty');
        $t->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
        Schema::dropIfExists('sales');
        Schema::dropIfExists('sale_items');
        Schema::dropIfExists('stock_movements');
    }
};
