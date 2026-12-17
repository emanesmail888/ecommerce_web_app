<?php

namespace App\Http\Controllers;

use App\Exceptions\InsufficientStockException;
use App\Http\Requests\AddressRequest;
use App\Services\CartService;
use App\Services\OrderService;
use App\Services\Payment\PaymentFactory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function __construct(
        private CartService $cart,
        private OrderService $orders,
        private PaymentFactory $payments,
    ) {
    }

    public function index(Request $request): View|RedirectResponse
    {
        if ($this->cart->count() === 0) {
            return redirect()->route('cart')->with('error', __('Your cart is empty.'));
        }

        return view('front.checkout', [
            'cartItems' => $this->cart->content(),
            'subtotal' => $this->cart->subtotal(),
            'tax' => $this->cart->tax(),
            'total' => $this->cart->total(),
            'address' => $request->user()->address,
            'methods' => $this->payments->available(),
        ]);
    }

    /**
     * 1) save the address  2) create the order (reserves stock)
     * 3) ask the PaymentFactory for the chosen gateway and start the payment.
     */
    public function makeCheckout(AddressRequest $request): RedirectResponse
    {
        if ($this->cart->count() === 0) {
            return redirect()->route('cart')->with('error', __('Your cart is empty.'));
        }

        $data = $request->validated();
        $method = $data['payment_type'];
        $user = $request->user();

        $this->orders->saveAddress($user, $data);

        try {
            $order = $this->orders->createFromCart($user, $method);
        } catch (InsufficientStockException $e) {
            return redirect()->route('cart')->with('error', $e->getMessage())->with('stockIssues', $e->issues);
        }

        $result = $this->payments->make($method)->pay($order);

        if ($result->isRedirect()) {
            $order->update(['transaction_id' => $result->transactionId]);

            return redirect()->away($result->redirectUrl);
        }

        if ($result->isCompleted()) {
            if ($result->paid) {
                $this->orders->markPaid($order, $result->transactionId);
            }
            $this->orders->placed($order);

            return redirect()->route('profile.thankyou')->with('order_id', $order->id);
        }

        $this->orders->cancel($order); // gives the stock back

        return redirect()->route('checkout')->with('error', $result->message);
    }
}
