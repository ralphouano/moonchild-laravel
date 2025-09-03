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
        Schema::table('orders', function (Blueprint $table) {
            if (!Schema::hasColumn('orders', 'carrier')) {
                $table->string('carrier', 100)->nullable()->after('tracking_number');
            }
            if (!Schema::hasColumn('orders', 'shipped_at')) {
                $table->timestamp('shipped_at')->nullable()->after('carrier');
            }
            if (!Schema::hasColumn('orders', 'delivered_at')) {
                $table->timestamp('delivered_at')->nullable()->after('shipped_at');
            }
            if (!Schema::hasColumn('orders', 'tracking_notes')) {
                $table->text('tracking_notes')->nullable()->after('delivered_at');
            }
            if (!Schema::hasColumn('orders', 'tracking_history')) {
                $table->json('tracking_history')->nullable()->after('tracking_notes');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            if (Schema::hasColumn('orders', 'tracking_history')) {
                $table->dropColumn('tracking_history');
            }
            if (Schema::hasColumn('orders', 'tracking_notes')) {
                $table->dropColumn('tracking_notes');
            }
            if (Schema::hasColumn('orders', 'delivered_at')) {
                $table->dropColumn('delivered_at');
            }
            if (Schema::hasColumn('orders', 'shipped_at')) {
                $table->dropColumn('shipped_at');
            }
            if (Schema::hasColumn('orders', 'carrier')) {
                $table->dropColumn('carrier');
            }
        });
    }
};
