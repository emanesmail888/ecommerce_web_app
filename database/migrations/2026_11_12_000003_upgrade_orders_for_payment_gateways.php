<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Prepares orders for the payment-gateway factory:
 *  - payment_method / payment_status columns
 *  - generic transaction_id (was paypal_transaction_id)
 *  - money stored as DECIMAL instead of formatted strings like "7,139.00"
 *  - size / color / unit price kept on each order line
 */
return new class extends Migration
{
    public function up(): void
    {
        // 1) Clean formatted money strings ("7,139.00" -> "7139.00") before changing the column type.
        foreach (DB::table('orders')->get(['id', 'total']) as $row) {
            DB::table('orders')->where('id', $row->id)->update(['total' => $this->toNumber($row->total)]);
        }
        foreach (DB::table('product_orders')->get(['id', 'total', 'tax']) as $row) {
            DB::table('product_orders')->where('id', $row->id)->update([
                'total' => $this->toNumber($row->total),
                'tax' => $this->toNumber($row->tax),
            ]);
        }

        Schema::table('orders', function (Blueprint $table) {
            $table->renameColumn('paypal_transaction_id', 'transaction_id');
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->decimal('total', 12, 2)->default(0)->change();
            $table->decimal('subtotal', 12, 2)->default(0)->after('status');
            $table->decimal('tax', 12, 2)->default(0)->after('subtotal');
            $table->string('payment_method', 30)->default('cod')->after('total');
            $table->string('payment_status', 20)->default('unpaid')->after('payment_method');
            $table->timestamp('paid_at')->nullable()->after('payment_status');
            $table->index(['payment_method', 'payment_status'], 'orders_payment_index');
        });

        Schema::table('product_orders', function (Blueprint $table) {
            $table->decimal('total', 12, 2)->default(0)->change();
            $table->decimal('tax', 12, 2)->default(0)->change();
            $table->decimal('price', 12, 2)->default(0)->after('qty');
            $table->string('size', 20)->nullable()->after('price');
            $table->string('color', 30)->nullable()->after('size');
        });

        // Back-fill unit price for existing lines.
        foreach (DB::table('product_orders')->get(['id', 'total', 'qty']) as $row) {
            DB::table('product_orders')->where('id', $row->id)->update([
                'price' => $row->qty > 0 ? round($row->total / $row->qty, 2) : 0,
            ]);
        }

        // Old orders: sub-total = sum of their lines.
        foreach (DB::table('orders')->get(['id', 'total']) as $order) {
            $subtotal = DB::table('product_orders')->where('order_id', $order->id)->sum('total');
            DB::table('orders')->where('id', $order->id)->update([
                'subtotal' => $subtotal,
                'tax' => max(0, $order->total - $subtotal),
            ]);
        }
    }

    public function down(): void
    {
        Schema::table('product_orders', function (Blueprint $table) {
            $table->dropColumn(['price', 'size', 'color']);
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->dropIndex('orders_payment_index');
            $table->dropColumn(['subtotal', 'tax', 'payment_method', 'payment_status', 'paid_at']);
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->renameColumn('transaction_id', 'paypal_transaction_id');
        });

        Schema::table('orders', fn (Blueprint $t) => $t->string('total')->change());
        Schema::table('product_orders', function (Blueprint $t) {
            $t->string('total')->change();
            $t->string('tax')->change();
        });
    }

    private function toNumber(mixed $value): string
    {
        $clean = preg_replace('/[^0-9.\-]/', '', (string) $value);

        return $clean === '' ? '0' : $clean;
    }
};
