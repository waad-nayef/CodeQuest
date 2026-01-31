@extends('layouts.student')

@section('content')
    <div class="container py-5 text-center">
        <h2>Payment Successful</h2>
        <p>You are now enrolled in your courses.</p>

        <a href="{{ route('student.my-courses') }}" class="btn btn-primary mt-3">
            Go to My Courses
        </a>
    </div>
@endsection
