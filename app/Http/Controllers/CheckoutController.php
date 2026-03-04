<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\Checkout\CheckoutService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class CheckoutController extends Controller
{
    public function __construct(
        private readonly CheckoutService $checkout,
    ) {}

    public function index()
    {
        $userId = Auth::id();
        $totals = $this->checkout->getCartTotals($userId);

        return view('student.checkout', $totals);
    }

    public function paypal()
    {
        $userId = Auth::id();

        try {
            $result = $this->checkout->startPaypalCheckout(
                userId: $userId,
                returnRouteName: 'checkout.success',
                cancelRouteName: 'student.checkout.cancel',
            );
        } catch (\DomainException $e) {
            return redirect()
                ->route('student.checkout')
                ->with('error', $e->getMessage());
        } catch (\Throwable $e) {
            Log::error('PayPal order creation failed', [
                'user_id' => $userId,
                'message' => $e->getMessage(),
            ]);

            return redirect()
                ->route('student.checkout')
                ->with('error', 'Unable to start PayPal payment. Please try again.');
        }

        return redirect($result['approve_url']);
    }

    public function success(Request $request, Order $order)
    {
        $userId = Auth::id();

        try {
            $this->checkout->completePaypalOrder($request, $order, $userId);
        } catch (\Throwable $e) {
            Log::error('PayPal capture failed', [
                'order_id' => $order->id,
                'user_id' => $userId,
                'paypal_order_id' => $order->paypal_order_id,
                'message' => $e->getMessage(),
            ]);

            return redirect()
                ->route('student.checkout')
                ->with('error', 'Payment capture failed. Please try again.');
        }

        return redirect()
            ->route('student.my-courses')
            ->with('payment_success', true);
    }

    public function cancel(Order $order)
    {
        $this->checkout->cancelOrder($order, Auth::id());

        return redirect()
            ->route('student.checkout')
            ->with('payment_cancelled', true);
    }
}
