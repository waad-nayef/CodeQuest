@extends('layouts.instructor')
@section('title', 'Code Quest | Generate Course')

@section('content')

    <main class="main">

        <!-- Page Title -->
        <div class="page-title light-background">
            <div class="container d-lg-flex justify-content-between align-items-center">
                <h1 class="mb-2 mb-lg-0">Generate Course from Template</h1>
                <nav class="breadcrumbs">
                    <ol>
                        <li><a href="{{ route('instructor.home') }}">Home</a></li>
                        <li class="current">Course Generator</li>
                    </ol>
                </nav>
            </div>
        </div>

        <section class="section">
            <div class="container">

                <div class="row justify-content-center">
                    <div class="col-lg-10">

                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <div class="card p-4">
                            <div class="card-body">
                                <h2 class="mb-4 text-center">Generate Course from Template</h2>

                                <form action="{{ route('instructor.generate-course-submit') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="format_type" value="text">

                                    <!-- Clickable text -->
                                    <div class="mb-2">
                                        <span style="cursor:pointer; text-decoration: underline;" onclick="showFormat()">
                                            Follow the required format
                                        </span>
                                    </div>

                                    <textarea class="form-control mb-4" name="course_data" rows="25" style="font-family: monospace; font-size: 14px;"
                                        required></textarea>

                                    <div class="d-grid gap-2">
                                        <button type="submit" class="btn btn-primary btn-lg">
                                            Generate Course
                                        </button>

                                        <a href="{{ route('instructor.home') }}" class="btn btn-outline-secondary btn-lg">
                                            Cancel
                                        </a>
                                    </div>
                                </form>

                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </section>

    </main>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        const formatText = `Format Rules:
COURSE: Course title (required)
CATEGORY: Category ID number (1=Web Development, 2=Data Science, 3=Design, etc.)
DIFFICULTY: beginner, intermediate, or advanced
PRICING: free or paid
PRICE: Price amount (only if pricing is paid)
SHORT: Short description (max 160 characters)
DESCRIPTION: Full course description
MODULE: Start a new module
MODULE_DESC: Module description (optional)
TOPIC: Start a new topic under current module
PROJECT: Start a new project
HOURS: Estimated hours for project`;

        function showFormat() {
            Swal.fire({
                title: 'Required Format',
                html: `
                <textarea
                    id="formatContent"
                    style="width:100%; height:300px;"
                    readonly>${formatText}</textarea>
            `,
                showCancelButton: true,
                confirmButtonText: 'Copy',
                cancelButtonText: 'Close',
                preConfirm: () => {
                    const textArea = document.getElementById('formatContent');
                    textArea.select();
                    document.execCommand('copy');

                    Swal.fire({
                        icon: 'success',
                        title: 'Copied',
                        text: 'Format rules copied to clipboard'
                    });
                }
            });
        }
    </script>


@endsection
