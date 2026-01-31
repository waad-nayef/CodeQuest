<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Enrollment;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;

class CheckoutController extends Controller
{
    public function index()
    {
        $cartItems = CartItem::with('course')
            ->where('user_id', Auth::id())
            ->get();

        $subtotal = $cartItems->sum(fn ($item) => $item->course->price ?? 0);
        $tax = 0;
        $total = $subtotal + $tax;

        return view('student.checkout', compact(
            'cartItems',
            'subtotal',
            'tax',
            'total'
        ));
    }

    public function paypal()
    {
        $cartItems = CartItem::with('course')
            ->where('user_id', Auth::id())
            ->get();

        if ($cartItems->isEmpty()) {
            return redirect()
                ->route('student.checkout')
                ->with('error', 'Your cart is empty');
        }

        $total = $cartItems->sum(fn ($item) => $item->course->price ?? 0);

        $order = Order::create([
            'user_id' => Auth::id(),
            'total_amount' => $total,
            'status' => 'pending',
        ]);

        $token = Http::asForm()
            ->withBasicAuth(
                config('services.paypal.client_id'),
                config('services.paypal.secret')
            )
            ->post(config('services.paypal.base_url') . '/v1/oauth2/token', [
                'grant_type' => 'client_credentials',
            ])
            ->json()['access_token'];

        $response = Http::withToken($token)
            ->post(config('services.paypal.base_url') . '/v2/checkout/orders', [
                'intent' => 'CAPTURE',
                'purchase_units' => [[
                    'amount' => [
                        'currency_code' => 'USD',
                        'value' => number_format($total, 2, '.', ''),
                    ],
                ]],
                'application_context' => [
                    'return_url' => route('checkout.success', $order->id),
                    'cancel_url' => route('checkout.cancel'),
                ],
            ])
            ->json();

        $order->update([
            'paypal_order_id' => $response['id'],
        ]);

        foreach ($response['links'] as $link) {
            if ($link['rel'] === 'approve') {
                return redirect($link['href']);
            }
        }

        return redirect()
            ->route('student.checkout')
            ->with('error', 'Unable to start PayPal payment');
    }

    public function success(Order $order)
    {
        if ($order->status === 'paid') {
            return redirect()->route('student.my-courses');
        }

        $cartItems = CartItem::where('user_id', Auth::id())->get();

        foreach ($cartItems as $item) {
            Enrollment::firstOrCreate([
                'user_id' => Auth::id(),
                'course_id' => $item->course_id,
            ]);
        }

        CartItem::where('user_id', Auth::id())->delete();

        $order->update(['status' => 'paid']);

        return redirect()
            ->route('student.my-courses')
            ->with('payment_success', true);
    }

    public function cancel()
    {
        return redirect()
            ->route('student.checkout')
            ->with('payment_cancelled', true);
    }
}
