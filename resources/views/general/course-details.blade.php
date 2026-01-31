@extends(auth()->check() ? 'layouts.student' : 'layouts.visitor')
@section('title', 'Code Quest | ' . $course->title)
@section('content')
    <main class="main">
        <!-- Page Title -->
        <div class="page-title light-background">
            <div class="container d-lg-flex justify-content-between align-items-center">
                <h1 class="mb-2 mb-lg-0">Course Details</h1>
                <nav class="breadcrumbs">
                    <ol>
                        <li><a href="{{ auth()->check() ? route('student.home') : route('visitor.home') }}">Home</a></li>
                        <li class="current">Course Details</li>
                    </ol>
                </nav>
            </div>
        </div><!-- End Page Title -->

        <!-- Course Details Section -->
        <section id="course-details" class="course-details section">

            <div class="container" data-aos="fade-up" data-aos-delay="100">

                <div class="row">

                    <div class="col-lg-8">

                        <!-- Course Hero -->
                        <div class="course-hero" data-aos="fade-up" data-aos-delay="200">
                            <div class="hero-content">

                                <h1>{{ $course->title }}</h1>

                                <div class="course-meta d-flex flex-wrap gap-3 mb-3">
                                    <span><i class="bi bi-collection"></i> {{ $course->modules->count() }} modules •
                                        {{ $course->projects->count() }} projects</span>
                                    <span><i class="bi bi-tag"></i>
                                        {{ $course->pricing === 'paid' ? '$' . number_format($course->price, 2) : 'FREE' }}</span>
                                </div>

                                <p class="course-subtitle">
                                    {{ $course->short_description }}
                                </p>

                                <div class="instructor-card mt-4">
                                    <img src="{{ asset('general/img/person/instructors/' . $course->instructor->profile_picture) }}"
                                        alt="Instructor" class="instructor-image">

                                    <div class="instructor-details">
                                        <h5>Created by {{ $course->instructor->name }}</h5>
                                        <span>{{ $course->instructor->headline }}</span>

                                    </div>
                                </div>

                            </div>
                        </div><!-- End Course Hero -->

                        <div class="course-nav-tabs" data-aos="fade-up" data-aos-delay="300">

                            <div class="tab-content" id="course-detailsCourseTabContent">

                                <div class="tab-pane fade show active" id="course-detailsoverview" role="tabpanel">

                                    <div class="overview-section">
                                        <h3>Course Description</h3>
                                        <p>{{ $course->full_description }}</p>

                                    </div>
                                    <div class="curriculum-overview">
                                        <div class="curriculum-stats">
                                            <div class="stat">
                                                <i class="bi bi-journals"></i>
                                                <span>{{ $course->modules->count() }} Modules</span>
                                            </div>
                                            <div class="stat">
                                                <i class="bi bi-tools"></i>
                                                <span>{{ $course->projects->count() }} Projects</span>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="accordion" id="curriculumAccordion">

                                        @foreach ($course->modules as $module)
                                            <div class="accordion-item curriculum-module">
                                                <h2 class="accordion-header">
                                                    <button class="accordion-button collapsed" type="button"
                                                        data-bs-toggle="collapse"
                                                        data-bs-target="#module{{ $module->id }}">
                                                        <div class="module-info">
                                                            <span class="module-title">
                                                                Module {{ $module->order }} | {{ $module->title }}
                                                            </span>
                                                            <span class="module-meta">
                                                                {{ $module->topics->count() }} Topics
                                                            </span>
                                                        </div>
                                                    </button>
                                                </h2>

                                                <div id="module{{ $module->id }}" class="accordion-collapse collapse"
                                                    data-bs-parent="#curriculumAccordion">
                                                    <div class="accordion-body">
                                                        <div class="lessons-list">
                                                            @foreach ($module->topics as $topic)
                                                                <div class="lesson">
                                                                    <i class="bi bi-lock"></i>
                                                                    <span class="lesson-title">{{ $topic->title }}</span>
                                                                    <span class="lesson-time">{{ $topic->xp_points }}
                                                                        XP</span>
                                                                </div>
                                                            @endforeach
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach


                                        @foreach ($course->projects as $project)
                                            <div class="accordion-item curriculum-module project-static">
                                                <h2 class="accordion-header">
                                                    <div class="accordion-button project-label">
                                                        <div class="module-info">
                                                            <span class="module-title">
                                                                <i class="bi bi-lock"></i>
                                                                Project {{ $project->order }} | {{ $project->title }}
                                                            </span>
                                                        </div>
                                                    </div>
                                                </h2>
                                            </div>
                                        @endforeach

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4">

                        <!-- Enrollment Card -->
                        <div class="enrollment-card" data-aos="fade-up" data-aos-delay="200">

                            <div class="card-header">
                                <div class="price-display">
                                    <span class="join-course-card">Ready to Start Learning?</span>
                                </div>
                                <div class="enrollment-count">
                                    <span>Create a free account to unlock this course and track your progress.</span>
                                </div>
                            </div>

                            <div class="card-body">
                                @auth
                                    <div class="course-highlights">
                                        <div class="action-buttons">

                                            <form method="POST" action="{{ route('student.enroll', $course->id) }}"
                                                style="width:100%">
                                                @csrf
                                            
                                            </form>
                                            <form method="POST" action="{{ route('cart.add') }}" style="width:100%">
                                                @csrf
                                                <input type="hidden" name="course_id" value="{{ $course->id }}">

                                                <button type="submit" class="btn-secondary w-100">
                                                    Add to cart
                                                </button>
                                            </form>

                                        </div>
                                    </div>
                                @else
                                    <div class="course-highlights">
                                        <div class="action-buttons">
                                            <a class="btn-primary" href='{{ route('register') }}'>Sign Up to Enroll</a>
                                            <a class="btn-secondary" href=' {{ route('login') }}'>Have an Account? Login</a>
                                        </div>
                                    </div>
                                @endauth

                            </div><!-- End Enrollment Card -->
                        </div>

                    </div>

                </div>

        </section><!-- /Course Details Section -->


    </main>
@endsection
