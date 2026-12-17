<?php

namespace App\Services;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Exceptions\InsufficientStockException;
use App\Models\Address;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Notifications\LowStockNotification;
use App\Notifications\NewOrderNotification;
use Illuminate\Support\Facades\DB;

/**
 * Creates orders from the cart and manages their lifecycle.
 * Replaces the old CheckoutService.
 */
class OrderService
{
    public const LOW_STOCK_THRESHOLD = 3;

    public function __construct(
        private CartService $cart,
        private AdminNotifier $notifier,
        private CatalogCache $cache,
    ) {
    }

    public function saveAddress(User $user, array $data): Address
    {
        return Address::updateOrCreate(['user_id' => $user->id], $data);
    }

    /**
     * Turn the cart into an order. Runs in a transaction and locks the product
     * rows, so two customers can never buy the last item at the same time.
     *
     * @throws InsufficientStockException
     */
    public function createFromCart(User $user, string $paymentMethod): Order
    {
        $lines = $this->cart->content();

        $order = DB::transaction(function () use ($user, $paymentMethod, $lines) {
            $products = Product::whereIn('id', $lines->pluck('id')->unique())
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $issues = [];
            foreach ($lines->groupBy('id') as $productId => $rows) {
                $qty = $rows->sum('qty');
                $product = $products->get($productId);
                if (! $product || $product->stock < $qty) {
                    $issues[] = [
                        'product_id' => (int) $productId,
                        'name' => $product?->display_name ?? '#'.$productId,
                        'requested' => (int) $qty,
                        'available' => (int) ($product->stock ?? 0),
                    ];
                }
            }

            if ($issues) {
                throw new InsufficientStockException($issues);
            }

            $order = $user->orders()->create([
                'status' => OrderStatus::Pending,
                'subtotal' => $this->cart->subtotal(),
                'tax' => $this->cart->tax(),
                'total' => $this->cart->total(),
                'payment_method' => $paymentMethod,
                'payment_status' => PaymentStatus::Unpaid,
            ]);

            foreach ($lines as $line) {
                $order->items()->create([
                    'product_id' => $line->id,
                    'qty' => $line->qty,
                    'price' => $line->price,
                    'size' => $line->options->size,
                    'color' => $line->options->color,
                    'tax' => round($line->tax * $line->qty, 2),
                    'total' => round($line->price * $line->qty, 2),
                ]);

                $products[$line->id]->decrement('stock', $line->qty);
            }

            return $order;
        });

        $this->cache->flush(); // stock changed

        return $order;
    }

    /** Called once the order is confirmed (COD right away, online payments after capture). */
    public function placed(Order $order): void
    {
        $this->cart->clear();
        $this->notifier->notify(new NewOrderNotification($order));

        $low = Product::whereIn('id', $order->items()->pluck('product_id'))
            ->where('stock', '<=', self::LOW_STOCK_THRESHOLD)
            ->get();

        foreach ($low as $product) {
            $this->notifier->notify(new LowStockNotification($product));
        }
    }

    public function markPaid(Order $order, ?string $transactionId): void
    {
        $order->update([
            'payment_status' => PaymentStatus::Paid,
            'transaction_id' => $transactionId ?? $order->transaction_id,
            'paid_at' => now(),
            'status' => OrderStatus::Processing,
        ]);
    }

    /** Cancel an order and put its items back in stock (only once). */
    public function cancel(Order $order): void
    {
        if ($order->status === OrderStatus::Cancelled) {
            return;
        }

        DB::transaction(function () use ($order) {
            foreach ($order->items as $item) {
                Product::whereKey($item->product_id)->increment('stock', $item->qty);
            }

            $order->update([
                'status' => OrderStatus::Cancelled,
                'payment_status' => $order->payment_status === PaymentStatus::Paid ? PaymentStatus::Refunded : PaymentStatus::Failed,
            ]);
        });

        $this->cache->flush();
    }

    public function updateStatus(Order $order, OrderStatus $status): void
    {
        if ($status === OrderStatus::Cancelled) {
            $this->cancel($order);

            return;
        }

        $order->update(['status' => $status]);

        if ($status === OrderStatus::Delivered && $order->payment_method === 'cod') {
            $order->update(['payment_status' => PaymentStatus::Paid, 'paid_at' => now()]);
        }
    }
}
