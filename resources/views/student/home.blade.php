@extends('layouts.student')

@section('title', 'Code Quest | Home')

@section('content')

    <main class="main">

        <!-- Welcome Section -->
        <div class="welcome-section">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-12" data-aos="fade-up">
                        <h1 id="greeting">Hello, {{ $user->name }} 👋</h1>
                        <p>Ready to continue your quest?</p>
                    </div>
                </div>
            </div>
        </div><!-- End Welcome Section -->

        <!-- Continue Learning Section -->
        @if ($lastEnrollment)
            <section class="section">
                <div class="container">
                    <div class="section-header" data-aos="fade-up">
                        <h2>Continue Where You Left Off</h2>
                    </div>

                    <div class="continue-learning-card" data-aos="fade-up" data-aos-delay="100">
                        <div class="row g-0">
                            <div class="col-md-4">
                                <div class="card-image">
                                    <img src="{{ asset('general/img/education/' . $lastEnrollment->course->thumbnail) }}"
                                        alt="{{ $lastEnrollment->course->title }}" class="img-fluid">
                                </div>
                            </div>
                            <div class="col-md-8">
                                <div class="card-body">
                                    <h3>{{ $lastEnrollment->course->title }}</h3>
                                    <p class="course-meta">
                                        <i class="bi bi-book"></i>
                                        Topic {{ $lastEnrollment->lastTopic->order }}:
                                        {{ $lastEnrollment->lastTopic->title }}<br>

                                    </p>
                                    <div class="progress-bar-custom">
                                        <div class="progress-fill"
                                            style="width: {{ $lastEnrollment->progress_percentage }}%;">
                                        </div>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <span style="color: #666;">{{ $lastEnrollment->progress_percentage }}%
                                            Complete</span>
                                        <span
                                            style="color: #999; font-size: 0.9rem;">{{ $lastEnrollment->course->modules->count() }}
                                            of {{ $lastEnrollment->course->modules->count() }} modules completed</span>
                                    </div>
                                    <a href="{{ route('student.topic', ['topic' => $lastEnrollment->lastTopic->id]) }}"
                                        class="btn-continue">Continue Learning</a>
                                </div>
                            </div>
                        </div>

                    </div>
            </section><!-- End Continue Learning Section -->
        @endif
        <!-- My Enrolled Courses Section -->
        <section class="section light-background">
            <div class="container">
                <div class="section-header" data-aos="fade-up">
                    <h2>My Courses</h2>
                    <a href="{{ route('student.my-courses') }}" class="view-all-link">
                        {{ $enrollments->count() > 0 ? 'View all →' : '' }}</a>
                </div>
                @if ($enrollments->count() > 0)
                    <div class="row gy-4">
                        @foreach ($enrollments as $enrollment)
                            <!-- Course Card -->
                            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
                                <div class="course-card">
                                    <div class="course-image">
                                        <img src="{{ asset('general/img/education/' . $enrollment->course->thumbnail) }}"
                                            alt="Course" class="img-fluid">
                                    </div>
                                    <div class="course-content">

                                        <h3>{{ $enrollment->course->title }}</h3>
                                        <div class="progress-info">
                                            <div class="progress-text">
                                                <span>Progress</span>
                                                <span class="percentage">{{ $enrollment->progress_percentage }}%</span>
                                            </div>
                                            <div class="progress-bar-custom">
                                                <div class="progress-fill"
                                                    style="width: {{ $enrollment->progress_percentage }}%;"></div>
                                            </div>
                                            <div class="progress-details">{{ $enrollment->completed_modules }} of
                                                {{ $enrollment->course->modules->count() }} modules completed</div>
                                        </div>
                                        <a href="{{ route('student.enrolled-course-details', $enrollment->course->id) }}"
                                            class="btn-course">Continue</a>

                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="empty-state" data-aos="fade-up">
                        <div class="icon"><i class="bi bi-journals"></i></div>
                        <h3>You haven't enrolled in any courses yet</h3>
                        <p>Start your learning journey today by browsing our course catalog</p>
                        <a href="{{ route('courses') }}" class="btn">Browse Courses</a>
                    </div>
            </div>
            @endif
        </section><!-- End My Enrolled Courses Section -->

        <!-- Progress Overview Section -->
        <section id="progress-overview" class="about section">
            <div class="container" data-aos="fade-up" data-aos-delay="100">
                <h2> {{ $enrollments->count() > 0 ? 'Your Progress at a Glance' : 'Start your journey!' }} </h2>

                <div class="row mt-5 pt-4">

                    <!-- Courses Completed -->
                    <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="200">
                        <div class="mission-card">
                            <div class="icon-box">
                                <i class="bi bi-check-circle"></i>
                            </div>
                            <h3>Courses Completed</h3>
                            <p><strong>{{ $enrollments->where('progress_percentage', 100)->count() }}</strong> courses
                                successfully
                                finished.</p>
                        </div>
                    </div>

                    <!-- Topics Completed -->
                    <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="300">
                        <div class="mission-card">
                            <div class="icon-box">
                                <i class="bi bi-file-earmark-text"></i>
                            </div>
                            <h3>Topics Completed</h3>
                            <p><strong>{{ $enrollments->sum('completed_topics') }}</strong> topics mastered so far.
                            </p>
                        </div>
                    </div>

                    <!-- Learning Streak -->
                    <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="400">
                        <div class="mission-card">
                            <div class="icon-box">
                                <i class="bi bi-tools"></i>
                            </div>
                            <h3>Projects</h3>
                            <p><strong>{{ $enrollments->sum('completed_projects') }}</strong> completed projects.</p>
                        </div>
                    </div>

                    <!-- Experience Points -->
                    <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="500">
                        <div class="mission-card">
                            <div class="icon-box">
                                <i class="bi bi-star-fill"></i>
                            </div>
                            <h3>Experience Points</h3>
                            <p><strong>{{ $user->student->total_xp ?? 0 }}</strong> earned across courses.</p>
                        </div>
                    </div>

                </div>
            </div>
        </section>
        <!-- End Progress Overview Section -->

    </main>

@endsection
