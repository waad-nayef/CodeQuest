@extends('layouts.student')
@section('title', 'Code Quest | ' . $course->title)
@section('content')

<main class="main">

    <!-- Page Title -->
    <div class="page-title light-background">
        <div class="container d-lg-flex justify-content-between align-items-center">
            <h1 class="mb-2 mb-lg-0">Course Overview</h1>
            <nav class="breadcrumbs">
                <ol>
                    <li><a href="{{ route('student.home') }}">Home</a></li>
                    <li><a href="{{ route('student.my-courses') }}">My Courses</a></li>
                    <li class="current">{{ $course->title }}</li>
                </ol>
            </nav>
        </div>
    </div>
    <!-- End Page Title -->

    <!-- Course Details Section -->
    <section id="course-details" class="course-details section">
        <div class="container" data-aos="fade-up" data-aos-delay="100">

            <div class="row justify-content-center">
                <div class="col-lg-10">

                    <!-- Course Hero -->
                    <div class="course-hero" data-aos="fade-up" data-aos-delay="300">
                        <div class="hero-content">

                            <h1>{{ $course->title }}</h1>

                            <div class="course-meta d-flex flex-wrap gap-3 mb-3">
                                <span>
                                    <i class="bi bi-collection"></i>
                                    {{ $course->modules->count() }} modules •
                                    {{ $course->projects->count() }} projects
                                </span>
                            </div>

                            <div class="instructor-card mt-4">
                                <img src="{{ asset('general/img/person/instructors/' . $course->instructor->profile_picture) }}"
                                    alt="Instructor" class="instructor-image">

                                <div class="instructor-details">
                                    <h5>Created by {{ $course->instructor->name }}</h5>
                                    <span>{{ $course->instructor->user->headline ?? 'Instructor' }}</span>
                                </div>
                            </div>

                        </div>
                    </div>
                    <!-- End Course Hero -->

                    <!-- Tabs -->
                    <div class="course-nav-tabs" data-aos="fade-up" data-aos-delay="400">
                        <ul class="nav nav-tabs" role="tablist">
                            <li class="nav-item">
                                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#overview">
                                    <i class="bi bi-layout-text-window-reverse"></i> Overview
                                </button>
                            </li>
                            <li class="nav-item">
                                <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#curriculum">
                                    <i class="bi bi-list-ul"></i> Curriculum
                                </button>
                            </li>
                            <li class="nav-item">
                                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#leaderboard">
                                    <i class="bi bi-trophy"></i> Leaderboard
                                </button>
                            </li>
                        </ul>

                        <div class="tab-content">

                            <!-- Overview -->
                            <div class="tab-pane fade" id="overview">
                                <div class="overview-section">
                                    <h3>Course Description</h3>
                                    <p>{!! nl2br(e($course->full_description)) !!}</p>
                                </div>
                            </div>

                            <!-- Curriculum -->
                            <div class="tab-pane fade show active" id="curriculum">

                                <div class="curriculum-overview">
                                    <div class="curriculum-stats">
                                        <div class="stat">
                                            <i class="bi bi-journal-text"></i>
                                            <span>{{ $course->modules->count() }} Sections</span>
                                        </div>
                                        <div class="stat">
                                            <i class="bi bi-tools"></i>
                                            <span>{{ $course->projects->count() }} Projects</span>
                                        </div>
                                    </div>
                                </div>

                                <div class="accordion" id="curriculumAccordion">

                                    {{-- Modules & Topics --}}
                                    @foreach ($course->modules as $module)
                                        <div class="accordion-item curriculum-module">
                                            <h2 class="accordion-header">
                                                <button class="accordion-button collapsed" data-bs-toggle="collapse"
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

                                            <div id="module{{ $module->id }}" class="accordion-collapse collapse">
                                                <div class="accordion-body">
                                                    <div class="lessons-list">
                                                        @foreach ($module->topics as $topic)
                                                            <div class="lesson">
                                                                <i class="bi bi-journal-text"></i>
                                                                <a href="{{ route('student.topic', $topic->id) }}"
                                                                    class="lesson-title">
                                                                    {{ $topic->title }}
                                                                </a>
                                                                <span class="lesson-time">
                                                                    {{ $topic->xp_points }} XP
                                                                </span>
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach

                                    {{-- Projects --}}
                                    @foreach ($course->projects as $project)
                                        <div class="accordion-item curriculum-module project-item">
                                            <div class="project-row">
                                                <a href="{{ route('student.project', $project->id) }}"
                                                    class="project-link">
                                                    <i class="bi bi-tools"></i>&nbsp;&nbsp;
                                                    <span class="module-title">
                                                        Project {{ $project->order }} | {{ $project->title }}
                                                    </span>
                                                </a>
                                            </div>
                                        </div>
                                    @endforeach

                                </div>
                            </div>

                            <!-- Leaderboard -->
                            <div class="tab-pane fade" id="leaderboard">
                                <div class="overview-section">
                                    <h3>Top Performers</h3>
                                    <p class="mb-4">See how you rank against other students</p>
                                </div>

                                <div class="leaderboard-list">
                                    @forelse($leaderboard as $index => $user)
                                        <div class="leaderboard-item"
                                            @if ($user->id == Auth::id())
                                                style="border:2px solid var(--accent-color);background:color-mix(in srgb, var(--accent-color), transparent 95%);"
                                            @endif>
                                            <div class="leaderboard-rank">{{ $index + 1 }}</div>

                                            @if ($user->profile_picture)
                                                <img src="{{ asset('general/img/person/students/' . $user->profile_picture) }}"
                                                    class="leaderboard-avatar">
                                            @else
                                                <div class="leaderboard-avatar bg-secondary text-white">
                                                    {{ substr($user->name, 0, 2) }}
                                                </div>
                                            @endif

                                            <div class="leaderboard-info">
                                                <div class="leaderboard-name">
                                                    {{ $user->name }}
                                                    @if ($user->id == Auth::id()) (You) @endif
                                                </div>
                                            </div>

                                            <div class="leaderboard-xp">
                                                {{ $user->student->total_xp ?? 0 }} XP
                                            </div>
                                        </div>
                                    @empty
                                        <p class="text-muted text-center">
                                            No students on the leaderboard yet.
                                        </p>
                                    @endforelse
                                </div>
                            </div>

                        </div>
                    </div>
                    <!-- End Tabs -->

                </div>
            </div>

        </div>
    </section>
    <!-- End Course Details -->

</main>
@endsection
