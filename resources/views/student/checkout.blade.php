@extends('layouts.student')

@section('title', 'Checkout')

@section('content')
    <div class="container py-5">
        <div class="row">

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
                                    <img src="{{ asset('general/img/education/' . $item->course->thumbnail) }}"
                                        style="width:70px;height:70px;border-radius:8px;object-fit:cover;">
                                    <div class="ms-3 flex-grow-1">
                                        <h6>{{ $item->course->title }}</h6>
                                    </div>
                                    <strong>${{ number_format($item->course->price, 2) }}</strong>
                                </div>
                            @endforeach
                        @endif

                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card shadow-sm border-0">
                    <div class="card-body p-4">

                        <h5 class="fw-bold mb-4">Payment Summary</h5>

                        <div class="d-flex justify-content-between">
                            <span>Subtotal</span>
                            <span>${{ number_format($subtotal, 2) }}</span>
                        </div>

                        <div class="d-flex justify-content-between">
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
