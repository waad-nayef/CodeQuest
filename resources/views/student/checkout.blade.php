@extends('layouts.student')

@section('title', 'Checkout')

@section('content')
    <div class="container py-5">
        <div class="row">

            {{-- LEFT: ORDER SUMMARY --}}
            <div class="col-lg-8 mb-4">
                <div class="card shadow-sm border-0">
                    <div class="card-body p-4">

                        <h4 class="fw-bold mb-4">Order Summary</h4>

                        @if ($cartItems->isEmpty())
                            <div class="text-center py-5">
                                <i class="bi bi-cart-x fs-1 text-muted"></i>
                                <h5 class="mt-3">Your cart is empty</h5>
                                <a href="{{ route('courses') }}" class="btn btn-primary mt-3">
                                    Browse Courses
                                </a>
                            </div>
                        @else
                            @foreach ($cartItems as $item)
                                <div class="d-flex align-items-center border-bottom pb-3 mb-3">

                                    {{-- COURSE IMAGE --}}
                                    <img src="{{ asset('general/img/education/' . $item->course->thumbnail) }}"
                                        style="width:70px;height:70px;border-radius:8px;object-fit:cover;"
                                        alt="{{ $item->course->title }}">

                                    {{-- COURSE INFO --}}
                                    <div class="ms-3 flex-grow-1">
                                        <h6 class="mb-1">{{ $item->course->title }}</h6>

                                        {{-- REMOVE FROM CART --}}
                                        <form method="POST" action="{{ route('student.cart.remove', $item->id) }}">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="btn btn-link p-0 text-danger small">
                                                Remove
                                            </button>
                                        </form>
                                    </div>

                                    {{-- PRICE --}}
                                    <strong>
                                        ${{ number_format($item->course->price, 2) }}
                                    </strong>
                                </div>
                            @endforeach
                        @endif

                    </div>
                </div>
            </div>

            {{-- RIGHT: PAYMENT SUMMARY --}}
            <div class="col-lg-4">
                <div class="card shadow-sm border-0">
                    <div class="card-body p-4">

                        <h5 class="fw-bold mb-4">Payment Summary</h5>

                        <div class="d-flex justify-content-between mb-2">
                            <span>Subtotal</span>
                            <span>${{ number_format($subtotal, 2) }}</span>
                        </div>

                        <div class="d-flex justify-content-between mb-2">
                            <span>Tax</span>
                            <span>${{ number_format($tax, 2) }}</span>
                        </div>

                        <hr>

                        <div class="d-flex justify-content-between fw-bold fs-5 mb-4">
                            <span>Total</span>
                            <span>${{ number_format($total, 2) }}</span>
                        </div>

                        @if ($cartItems->isNotEmpty())
                            <form method="POST" action="{{ route('student.checkout.paypal') }}">
                                @csrf
                                <button class="btn btn-primary w-100 btn-lg">
                                    Pay ${{ number_format($total, 2) }}
                                </button>
                            </form>
                        @else
                            <button class="btn btn-secondary w-100" disabled>
                                Cart is empty
                            </button>
                        @endif

                    </div>
                </div>
            </div>

        </div>
    </div>
@endsection
