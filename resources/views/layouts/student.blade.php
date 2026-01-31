    <!DOCTYPE html>
    <html lang="en">

    <head>
        @include('partials.head')
    </head>

    <body>
        @include('student.partials.navbar')

        {{ $slot ?? '' }}
        @yield('content')

        @include('student.partials.footer')

        @include('partials.scripts')

        @stack('scripts')
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

        @if (session('payment_success'))
            <script>
                Swal.fire({
                    icon: 'success',
                    title: 'Payment Successful',
                    text: 'You are now enrolled!',
                    confirmButtonColor: '#3085d6'
                });
            </script>
        @endif

        @if (session('payment_cancelled'))
            <script>
                Swal.fire({
                    icon: 'info',
                    title: 'Payment Cancelled',
                    text: 'You cancelled the payment.',
                });
            </script>
        @endif

        @if (session('error'))
            <script>
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: '{{ session('error') }}',
                });
            </script>
        @endif

    </body>

    </html>
