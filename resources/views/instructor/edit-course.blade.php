@extends('layouts.instructor')
@section('title', 'Code Quest | Edit Course')

@section('content')
    <main class="main">
        <div class="page-title light-background">
            <div class="container d-lg-flex justify-content-between align-items-center">
                <h1 class="mb-2 mb-lg-0">
                    {{ $course->title ?? 'Create New Course' }}
                </h1>
                <nav class="breadcrumbs">
                    <ol>
                        <li><a href="{{ route('instructor.home') }}">Home</a></li>
                        <li class="current">{{ $course ? 'Edit Course' : 'Add Course' }}</li>
                    </ol>
                </nav>
            </div>
        </div>

        <section class="section">
            <div class="container">

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if (session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                <div class="mb-5">
                    <form method="POST" enctype="multipart/form-data"
                        action="{{ $course ? route('instructor.update-course', $course->id) : route('instructor.store-course') }}">
                        @csrf
                        @if ($course)
                            @method('PUT')
                        @endif

                        <div class="mb-4">
                            <label class="form-label fw-semibold">Course Title *</label>
                            <input type="text" name="courseTitle" class="form-control form-control-lg" required
                                minlength="10" value="{{ old('courseTitle', $course->title ?? '') }}">
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">Short Description *</label>
                            <textarea name="short_description" class="form-control" maxlength="160" required>{{ old('short_description', $course->short_description ?? '') }}</textarea>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">Full Description *</label>
                            <textarea name="full_description" class="form-control" rows="8" required>{{ old('full_description', $course->full_description ?? '') }}</textarea>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">Thumbnail</label>
                            <input type="file" name="courseThumbnail" class="form-control">
                            @if ($course && $course->thumbnail)
                                <small class="text-muted">Current: {{ $course->thumbnail }}</small>
                            @endif
                        </div>

                        <div class="row mb-4">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Category *</label>
                                <select name="category_id" class="form-control" required>
                                    <option value="">Choose</option>
                                    @foreach ($categories as $category)
                                        <option value="{{ $category->id }}" @selected(old('category_id', $course->category_id ?? '') == $category->id)>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Difficulty *</label>
                                <select name="difficulty" class="form-control" required>
                                    <option value="beginner" @selected(($course->difficulty ?? '') === 'beginner')>Beginner</option>
                                    <option value="intermediate" @selected(($course->difficulty ?? '') === 'intermediate')>Intermediate</option>
                                    <option value="advanced" @selected(($course->difficulty ?? '') === 'advanced')>Advanced</option>
                                </select>
                            </div>
                        </div>

                        <div class="row mb-4">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Pricing *</label>
                                <select name="pricing" id="pricing" class="form-control">
                                    <option value="free" @selected(($course->pricing ?? '') === 'free')>Free</option>
                                    <option value="paid" @selected(($course->pricing ?? '') === 'paid')>Paid</option>
                                </select>
                            </div>

                            <div class="col-md-6" id="priceWrapper"
                                style="display: {{ ($course->pricing ?? '') === 'paid' ? 'block' : 'none' }};">
                                <label class="form-label fw-semibold">Price ($)</label>
                                <input type="number" name="price" class="form-control"
                                    value="{{ $course->price ?? '' }}">
                            </div>
                        </div>

                        <div class="text-end">
                            <button type="submit" class="btn btn-primary btn-lg">
                                {{ $course ? 'Save Changes' : 'Create Course' }}
                            </button>
                        </div>
                    </form>
                </div>

                <div class="course-curriculum-section">
                    @if ($course)
                        <livewire:instructor.course-curriculum :course="$course" />

                        <div class="mt-4 text-end">
                            @php
                                $hasModules = $course->modules->isNotEmpty();
                                $hasTopics = $hasModules && $course->modules->some(fn($m) => $m->topics->isNotEmpty());
                                $canSubmit = $hasModules && $hasTopics;
                            @endphp

                            @if (!$canSubmit && $course->status === 'draft')
                                <p class="text-muted mb-2">
                                    <i class="bi bi-info-circle"></i>
                                    Add at least one module with one topic to submit for review
                                </p>
                            @endif

                            <form action="{{ route('instructor.submit-course-for-review', $course->id) }}" method="POST"
                                class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-primary btn-lg"
                                    @if (!$canSubmit) disabled @endif>
                                    Save Changes </button>
                            </form>

                        </div>
                    @else
                        <div class="alert alert-info">
                            Save the course first to manage curriculum.
                        </div>
                    @endif
                </div>

            </div>
        </section>
    </main>
@endsection

@push('scripts')
    <script>
        document.getElementById('pricing').addEventListener('change', function() {
            document.getElementById('priceWrapper').style.display =
                this.value === 'paid' ? 'block' : 'none';
        });
    </script>
@endpush
