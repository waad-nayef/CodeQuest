<?php

namespace App\Services\Checkout;

use App\Models\CartItem;
use App\Models\Enrollment;
use App\Models\Order;
use App\Services\PayPal\PayPalService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CheckoutService
{
    public function __construct(
        private readonly PayPalService $payPal,
    ) {}

    public function getCartTotals(int $userId): array
    {
        $cartItems = CartItem::with('course')
            ->where('user_id', $userId)
            ->get();

        $subtotal = $cartItems->sum(fn ($item) => $item->course->price ?? 0);
        $tax = 0;
        $total = $subtotal + $tax;

        return compact('cartItems', 'subtotal', 'tax', 'total');
    }

    /**
     * @return array{order: Order, approve_url: string}
     */
    public function startPaypalCheckout(int $userId, string $returnRouteName, string $cancelRouteName): array
    {
        $cartItems = CartItem::with('course')
            ->where('user_id', $userId)
            ->get();

        if ($cartItems->isEmpty()) {
            throw new \DomainException('Cart is empty.');
        }

        $total = $cartItems->sum(fn ($item) => $item->course->price ?? 0);

        return DB::transaction(function () use ($userId, $total, $returnRouteName, $cancelRouteName) {
            $order = Order::create([
                'user_id' => $userId,
                'total_amount' => $total,
                'status' => 'pending',
            ]);

            $returnUrl = route($returnRouteName, $order->id);
            $cancelUrl = route($cancelRouteName, $order->id);

            $paypalOrder = $this->payPal->createOrder(
                total: (float) $total,
                returnUrl: $returnUrl,
                cancelUrl: $cancelUrl,
            );

            $order->update([
                'paypal_order_id' => $paypalOrder['id'],
            ]);

            $approveUrl = null;
            foreach (($paypalOrder['links'] ?? []) as $link) {
                if (($link['rel'] ?? null) === 'approve' && ! empty($link['href'])) {
                    $approveUrl = $link['href'];
                    break;
                }
            }

            if (! is_string($approveUrl) || $approveUrl === '') {
                throw new \RuntimeException('Missing PayPal approve link.');
            }

            return ['order' => $order, 'approve_url' => $approveUrl];
        });
    }

    public function completePaypalOrder(Request $request, Order $order, int $userId): void
    {
        if ($order->user_id !== $userId) {
            abort(403);
        }

        if ($order->status === 'paid') {
            return;
        }

        $returnedPaypalOrderId = $request->query('token');
        if ($returnedPaypalOrderId && $order->paypal_order_id && $returnedPaypalOrderId !== $order->paypal_order_id) {
            throw new \RuntimeException('PayPal token mismatch.');
        }

        if (! $order->paypal_order_id) {
            throw new \RuntimeException('Missing PayPal order id.');
        }

        $capture = $this->payPal->captureOrder($order->paypal_order_id);
        $status = $capture['status'] ?? null;
        if ($status !== 'COMPLETED') {
            throw new \RuntimeException('Payment not completed.');
        }

        $captureId = data_get($capture, 'purchase_units.0.payments.captures.0.id');

        DB::transaction(function () use ($userId, $order, $captureId) {
            $cartItems = CartItem::where('user_id', $userId)->get();

            foreach ($cartItems as $item) {
                Enrollment::firstOrCreate([
                    'user_id' => $userId,
                    'course_id' => $item->course_id,
                ]);
            }

            CartItem::where('user_id', $userId)->delete();

            $update = ['status' => 'paid'];
            if (is_string($captureId) && $captureId !== '') {
                $update['paypal_capture_id'] = $captureId;
            }

            $order->update($update);
        });
    }

    public function cancelOrder(Order $order, int $userId): void
    {
        if ($order->user_id !== $userId) {
            abort(403);
        }

        if ($order->status !== 'paid') {
            $order->delete();
        }
    }
}

