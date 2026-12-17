<?php

namespace Tests\Feature;

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Notifications\NewOrderNotification;
use App\Services\Payment\Gateways\CashOnDeliveryGateway;
use App\Services\Payment\Gateways\PaypalGateway;
use App\Services\Payment\PaymentFactory;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use InvalidArgumentException;
use Tests\TestCase;

class CheckoutTest extends TestCase
{
    use RefreshDatabase;

    private array $address = ['fullName' => 'Test User', 'state' => 'Dakahlia', 'city' => 'Mansoura', 'country' => 'Egypt', 'pinCode' => '35511'];

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_factory_builds_the_right_gateway(): void
    {
        $factory = app(PaymentFactory::class);

        $this->assertInstanceOf(CashOnDeliveryGateway::class, $factory->make('cod'));
        $this->assertInstanceOf(PaypalGateway::class, $factory->make('paypal'));
        $this->assertSame(['cod', 'paypal'], $factory->keys());

        $this->expectException(InvalidArgumentException::class);
        $factory->make('bitcoin');
    }

    public function test_cash_on_delivery_checkout_creates_order_reduces_stock_and_notifies_admin(): void
    {
        Notification::fake();
        $user = User::where('email', 'customer@example.com')->first();

        $this->actingAs($user)->post('/cart/6', ['qty' => 2, 'size' => 'L', 'color' => 'red']);
        $this->actingAs($user)->get('/checkout')->assertOk()->assertSee('Cash on delivery');

        $this->actingAs($user)
            ->post('/makeCheckout', $this->address + ['payment_type' => 'cod'])
            ->assertRedirect(route('profile.thankyou'));

        $order = Order::with('items')->firstOrFail();
        $this->assertSame(OrderStatus::Pending, $order->status);
        $this->assertSame('cod', $order->payment_method);
        $this->assertSame('L', $order->items->first()->size);
        $this->assertSame(1, Product::find(6)->stock); // 3 - 2
        $this->assertDatabaseHas('addresses', ['user_id' => $user->id, 'city' => 'Mansoura']);

        Notification::assertSentTo(User::admins()->get(), NewOrderNotification::class);

        $this->actingAs($user)->get('/orders')->assertOk()->assertSee('#'.$order->id);
    }

    public function test_unknown_payment_method_is_rejected(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->post('/cart/3');

        $this->actingAs($user)->post('/makeCheckout', $this->address + ['payment_type' => 'bitcoin'])
            ->assertSessionHasErrors('payment_type');
        $this->assertDatabaseCount('orders', 0);
    }

    public function test_stock_is_checked_again_at_checkout(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->post('/cart/6', ['qty' => 3]);
        Product::find(6)->update(['stock' => 1]); // someone else bought them

        $this->actingAs($user)->post('/makeCheckout', $this->address + ['payment_type' => 'cod'])
            ->assertRedirect(route('cart'));
        $this->assertDatabaseCount('orders', 0);
    }

    public function test_admin_cancelling_an_order_restores_stock(): void
    {
        $user = User::factory()->create();
        $admin = User::admins()->first();
        $this->actingAs($user)->post('/cart/12', ['qty' => 2]);
        $this->actingAs($user)->post('/makeCheckout', $this->address + ['payment_type' => 'cod']);
        $order = Order::firstOrFail();
        $this->assertSame(14, Product::find(12)->stock); // 16 - 2

        $this->actingAs($admin)->patch("/admin/orders/{$order->id}", ['status' => 'cancelled'])->assertRedirect();

        $this->assertSame(16, Product::find(12)->stock);
        $this->assertSame(OrderStatus::Cancelled, $order->fresh()->status);
    }
}
