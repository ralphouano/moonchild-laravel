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
        // Add indexes for messages table
        Schema::table('messages', function (Blueprint $table) {
            $table->index(['sender_id', 'receiver_id'], 'idx_messages_sender_receiver');
            $table->index(['receiver_id', 'is_read'], 'idx_messages_unread');
            $table->index('created_at', 'idx_messages_created_at');
        });

        // Add indexes for orders table
        Schema::table('orders', function (Blueprint $table) {
            $table->index(['customer_id', 'status'], 'idx_orders_customer_status');
            $table->index('created_at', 'idx_orders_created_at');
            $table->index('status', 'idx_orders_status');
        });

        // Add indexes for order_items table
        Schema::table('order_items', function (Blueprint $table) {
            $table->index(['order_id', 'product_id'], 'idx_order_items_order_product');
            $table->index('product_id', 'idx_order_items_product');
        });

        // Add indexes for cart_items table
        Schema::table('cart_items', function (Blueprint $table) {
            $table->index(['user_id', 'product_id'], 'idx_cart_items_user_product');
            $table->index('user_id', 'idx_cart_items_user');
        });

        // Add indexes for products table
        Schema::table('products', function (Blueprint $table) {
            $table->index(['status', 'category'], 'idx_products_status_category');
            $table->index('stock', 'idx_products_stock');
            $table->index('created_at', 'idx_products_created_at');
        });

        // Add indexes for users table
        Schema::table('users', function (Blueprint $table) {
            $table->index('email', 'idx_users_email');
            $table->index('role', 'idx_users_role');
            $table->index('email_verified_at', 'idx_users_email_verified');
        });

        // Add indexes for stock_movements table
        Schema::table('stock_movements', function (Blueprint $table) {
            $table->index(['product_id', 'created_at'], 'idx_stock_movements_product_date');
            $table->index('type', 'idx_stock_movements_type');
            $table->index('performed_by', 'idx_stock_movements_performer');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Remove indexes from messages table
        Schema::table('messages', function (Blueprint $table) {
            $table->dropIndex('idx_messages_sender_receiver');
            $table->dropIndex('idx_messages_unread');
            $table->dropIndex('idx_messages_created_at');
        });

        // Remove indexes from orders table
        Schema::table('orders', function (Blueprint $table) {
            $table->dropIndex('idx_orders_customer_status');
            $table->dropIndex('idx_orders_created_at');
            $table->dropIndex('idx_orders_status');
        });

        // Remove indexes from order_items table
        Schema::table('order_items', function (Blueprint $table) {
            $table->dropIndex('idx_order_items_order_product');
            $table->dropIndex('idx_order_items_product');
        });

        // Remove indexes from cart_items table
        Schema::table('cart_items', function (Blueprint $table) {
            $table->dropIndex('idx_cart_items_user_product');
            $table->dropIndex('idx_cart_items_user');
        });

        // Remove indexes from products table
        Schema::table('products', function (Blueprint $table) {
            $table->dropIndex('idx_products_status_category');
            $table->dropIndex('idx_products_stock');
            $table->dropIndex('idx_products_created_at');
        });

        // Remove indexes from users table
        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex('idx_users_email');
            $table->dropIndex('idx_users_role');
            $table->dropIndex('idx_users_email_verified');
        });

        // Remove indexes from stock_movements table
        Schema::table('stock_movements', function (Blueprint $table) {
            $table->dropIndex('idx_stock_movements_product_date');
            $table->dropIndex('idx_stock_movements_type');
            $table->dropIndex('idx_stock_movements_performer');
        });
    }
};
