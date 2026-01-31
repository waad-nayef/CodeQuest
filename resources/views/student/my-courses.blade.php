@extends('layouts.student')

@section('title', 'Code Quest | My Courses')

@section('content')

    <main class="main">

        <!-- Page Title -->
        <div class="page-title light-background">
            <div class="container d-lg-flex justify-content-between align-items-center">
                <h1 class="mb-2 mb-lg-0">My Courses</h1>
                <nav class="breadcrumbs">
                    <ol>
                        <li><a href="{{ route('student.home') }}">Home</a></li>
                        <li class="current">My Courses</li>
                    </ol>
                </nav>
            </div>
        </div><!-- End Page Title -->

        <!-- My Courses Section -->
        <section id="my-courses" class="courses-2 section">
            <div class="container" data-aos="fade-up" data-aos-delay="100">

                <div class="content-tabs" data-aos="fade-up" data-aos-delay="150">
                    @if ($enrollments->count() == 0)
                        <div class="d-flex align-items-center justify-content-center text-center py-5" data-aos="fade-up">
                            <div class="p-5 rounded w-100">
                                <i class="bi bi-bookmark"
                                    style="font-size: 3rem; color: var(--accent-color); opacity: 0.3;"></i>
                                <h4 class="mb-2 mt-3">No courses</h4>
                            </div>
                        @else
                            <ul class="nav nav-tabs custom-tabs" id="courseTabs" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link active" id="in-progress-tab" data-bs-toggle="tab"
                                        data-bs-target="#in-progress" type="button" role="tab"
                                        aria-controls="in-progress" aria-selected="true">
                                        <i class="bi bi-play-circle"></i> In Progress
                                    </button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="not-started-tab" data-bs-toggle="tab"
                                        data-bs-target="#not-started" type="button" role="tab"
                                        aria-controls="not-started" aria-selected="false">
                                        <i class="bi bi-bookmark"></i> Not Started
                                    </button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="completed-tab" data-bs-toggle="tab"
                                        data-bs-target="#completed" type="button" role="tab" aria-controls="completed"
                                        aria-selected="false">
                                        <i class="bi bi-check-circle"></i> Completed
                                    </button>
                                </li>
                            </ul>

                            <div class="tab-content custom-tab-content" id="courseTabsContent">

                                <div class="tab-pane fade show active" id="in-progress" role="tabpanel"
                                    aria-labelledby="in-progress-tab">

                                    @foreach ($enrollments as $enrollment)
                                        @if ($enrollment->progress_percentage >= 0 && $enrollment->progress_percentage < 100)
                                            <div class="course-card mb-3" data-aos="fade-up" data-aos-delay="200">
                                                <div class="row g-0">
                                                    <div class="col-md-2">
                                                        <div class="course-image">
                                                            <img src="{{ asset('general/img/education/' . $enrollment->course->thumbnail) }}"
                                                                alt="Course" class="img-fluid"
                                                                style="height: 100%; object-fit: cover;">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-8">
                                                        <div class="course-content p-4">
                                                            <div
                                                                class="d-flex justify-content-between align-items-start mb-2">
                                                                <div>
                                                                    <h3 class="mb-2">{{ $enrollment->course->title }}</h3>
                                                                    <div class="course-meta mb-2">
                                                                        <span
                                                                            class="intermediate">{{ $enrollment->course->difficulty }}</span>
                                                                        <span class="text-muted ms-3"><i
                                                                                class="bi bi-calendar3 me-1"></i>Enrolled:
                                                                            {{ substr($enrollment->course->created_at, 0, -9) }}</span>

                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="progress-info mt-3">
                                                                <div class="d-flex justify-content-between mb-2">
                                                                    <span
                                                                        class="progress-text"><strong>Progress:&nbsp;</strong>{{ $enrollment->progress_percentage }}%
                                                                        Complete</span>
                                                                    <span class="progress-details">
                                                                        {{ $enrollment->completed_modules }} of
                                                                        {{ $enrollment->course->modules->count() }}
                                                                        modules</span>
                                                                </div>
                                                                <div class="progress" style="height: 8px;">
                                                                    <div class="progress-fill" role="progressbar"
                                                                        style="width: {{ $enrollment->progress_percentage }}%; background: linear-gradient(90deg, var(--accent-color) 0%, color-mix(in srgb, var(--accent-color), #fff 20%) 100%);"
                                                                        aria-valuenow="67" aria-valuemin="0"
                                                                        aria-valuemax="100">
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div
                                                        class="col-md-2 d-flex align-items-center justify-content-center p-3">
                                                        <a href="{{ route('student.enrolled-course-details', $enrollment->course->id) }}"
                                                            class="btn-course">Continue</a>
                                                    </div>
                                                </div>
                                            </div>
                                        @endif
                                    @endforeach
                                </div>

                                <div class="tab-pane fade" id="not-started" role="tabpanel"
                                    aria-labelledby="not-started-tab">

                                    @foreach ($enrollments as $enrollment)
                                        @if ($enrollment->progress_percentage == 0)
                                            <div class="course-card mb-3" data-aos="fade-up" data-aos-delay="200">
                                                <div class="row g-0">
                                                    <div class="col-md-2">
                                                        <div class="course-image">
                                                            <img src="{{ asset('general/img/education/' . $enrollment->course->thumbnail) }}"
                                                                alt="Course" class="img-fluid"
                                                                style="height: 100%; object-fit: cover;">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-8">
                                                        <div class="course-content p-4">
                                                            <div
                                                                class="d-flex justify-content-between align-items-start mb-2">
                                                                <div>
                                                                    <h3 class="mb-2">{{ $enrollment->course->title }}
                                                                    </h3>
                                                                    <div class="course-meta mb-2">
                                                                        <span
                                                                            class="intermediate">{{ $enrollment->course->difficulty }}</span>
                                                                        <span class="text-muted ms-3"><i
                                                                                class="bi bi-calendar3 me-1"></i>Enrolled:
                                                                            {{ substr($enrollment->course->created_at, 0, -9) }}</span>

                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="progress-info mt-3">
                                                                <div class="d-flex justify-content-between mb-2">
                                                                    <span
                                                                        class="progress-text"><strong>Progress:&nbsp;</strong>{{ $enrollment->progress_percentage }}%
                                                                        Complete</span>
                                                                    <span class="progress-details">
                                                                        {{ $enrollment->completed_modules }} of
                                                                        {{ $enrollment->course->modules->count() }}
                                                                        modules</span>
                                                                </div>
                                                                <div class="progress" style="height: 8px;">
                                                                    <div class="progress-fill" role="progressbar"
                                                                        style="width: {{ $enrollment->progress_percentage }}%; background: linear-gradient(90deg, var(--accent-color) 0%, color-mix(in srgb, var(--accent-color), #fff 20%) 100%);"
                                                                        aria-valuenow="67" aria-valuemin="0"
                                                                        aria-valuemax="100">
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div
                                                        class="col-md-2 d-flex align-items-center justify-content-center p-3">
                                                        <a href="{{ route('student.enrolled-course-details', $enrollment->course->id) }}"
                                                            class="btn-course">Start</a>
                                                    </div>
                                                </div>
                                            </div>
                                        @endif
                                    @endforeach
                                </div>

                                <div class="tab-pane fade" id="completed" role="tabpanel"
                                    aria-labelledby="completed-tab">


                                    @foreach ($enrollments as $enrollment)
                                        @if ($enrollment->progress_percentage == 100)
                                            <div class="course-card mb-3" data-aos="fade-up" data-aos-delay="200">
                                                <div class="row g-0">
                                                    <div class="col-md-2">
                                                        <div class="course-image">
                                                            <img src="{{ asset('general/img/education/' . $enrollment->course->thumbnail) }}"
                                                                alt="Course" class="img-fluid"
                                                                style="height: 100%; object-fit: cover;">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-8">
                                                        <div class="course-content p-4">
                                                            <div
                                                                class="d-flex justify-content-between align-items-start mb-2">
                                                                <div>
                                                                    <h3 class="mb-2">{{ $enrollment->course->title }}
                                                                    </h3>
                                                                    <div class="course-meta mb-2">
                                                                        <span
                                                                            class="intermediate">{{ $enrollment->course->difficulty }}</span>
                                                                        <span class="text-muted ms-3"><i
                                                                                class="bi bi-check-circle-fill text-success me-1"></i>Completed:
                                                                            {{ substr($enrollment->completed_at, 0, -9) }}</span>

                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="progress-info mt-3">
                                                                <div class="d-flex justify-content-between mb-2">
                                                                    <span
                                                                        class="progress-text"><strong>Progress:&nbsp;</strong>{{ $enrollment->progress_percentage }}%
                                                                        Complete</span>
                                                                    <span class="progress-details">
                                                                        {{ $enrollment->completed_modules }} of
                                                                        {{ $enrollment->course->modules->count() }}
                                                                        modules</span>
                                                                </div>
                                                                <div class="progress" style="height: 8px;">
                                                                    <div class="progress-fill" role="progressbar"
                                                                        style="width: {{ $enrollment->progress_percentage }}%; background: linear-gradient(90deg, var(--accent-color) 0%, color-mix(in srgb, var(--accent-color), #fff 20%) 100%);"
                                                                        aria-valuenow="67" aria-valuemin="0"
                                                                        aria-valuemax="100">
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div
                                                        class="col-md-2 d-flex align-items-center justify-content-center p-3">
                                                        <a href="{{ route('student.enrolled-course-details', $enrollment->course->id) }}"
                                                            class="btn-course">Review</a>
                                                    </div>
                                                </div>
                                            </div>
                                        @endif
                                    @endforeach

                                </div>
                            </div>
                    @endif
                </div>
        </section><!-- /My Courses Section -->

    </main>
@endsection
