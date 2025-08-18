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
        Schema::create('stock_movements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();
            $table->foreignId('order_id')->nullable()->constrained('orders')->nullOnDelete();
            // Signed change in units: positive for stock in, negative for stock out
            $table->integer('change');
            // Optional metadata
            $table->integer('before_stock')->nullable();
            $table->integer('after_stock')->nullable();
            $table->string('type', 50)->index(); // e.g., stock_in, order_confirm, order_cancel_restore, manual_adjustment
            $table->string('performed_by')->nullable();
            $table->text('note')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stock_movements');
    }
};
