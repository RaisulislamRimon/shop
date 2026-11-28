<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('order_number')->nullable()->after('id');
            $table->decimal('subtotal', 10, 2)->default(0)->after('total');
            $table->decimal('shipping_total', 10, 2)->default(0)->after('subtotal');
            $table->decimal('tax_total', 10, 2)->default(0)->after('shipping_total');
            $table->decimal('tax_rate', 5, 2)->default(0)->after('tax_total');
        });

        // Give existing orders a number and treat their old total as the subtotal.
        DB::table('orders')
            ->select('id', 'total', 'created_at')
            ->orderBy('id')
            ->chunkById(100, function ($orders) {
                foreach ($orders as $order) {
                    DB::table('orders')->where('id', $order->id)->update([
                        'order_number' => 'SHP-'.Carbon::parse($order->created_at)->format('Ymd').'-'.str_pad((string) $order->id, 6, '0', STR_PAD_LEFT),
                        'subtotal' => $order->total,
                    ]);
                }
            });

        Schema::table('orders', function (Blueprint $table) {
            $table->unique('order_number');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropUnique(['order_number']);
            $table->dropColumn(['order_number', 'subtotal', 'shipping_total', 'tax_total', 'tax_rate']);
        });
    }
};
