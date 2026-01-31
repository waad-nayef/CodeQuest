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
        </div><!-- End Page Title -->

        <!-- Course Details Section -->
        <section id="course-details" class="course-details section">

            <div class="container" data-aos="fade-up" data-aos-delay="100">

                <div class="row justify-content-center">

                    <div class="col-lg-10">

                        <!-- Progress Bar Container -->
                        <div class="progress-bar-container" data-aos="fade-up" data-aos-delay="200">
                            <h4>Your Progress: {{ $enrollment->progress_percentage }}%</h4>
                            <div class="progress-bar-wrapper">
                                <div class="progress-bar-fill" style="width: {{ $enrollment->progress_percentage }}%;">
                                    {{ $enrollment->progress_percentage }}%
                                </div>
                            </div>

                            <div class="student-action-buttons">
                                @if ($nextTopic)
                                    <button class="btn-primary"
                                        onclick="window.location.href='{{ route('student.topic', ['topic' => $nextTopic->id]) }}'"
                                        style="max-width: 300px; margin: 0 auto;">
                                        <i class="bi bi-play-circle me-2"></i>Continue Learning
                                    </button>
                                @elseif($enrollment->progress_percentage == 100)
                                    <div class="btn-success text-center py-2"
                                        style="max-width: 300px; margin: 0 auto; border-radius: 5px;">
                                        <i class="bi bi-check-circle-fill me-2"></i>Course Completed!
                                    </div>
                                @else
                                    <button class="btn-primary" onclick="window.location.href='#'"
                                        style="max-width: 300px; margin: 0 auto;">
                                        <i class="bi bi-play-circle me-2"></i>Start Learning
                                    </button>
                                @endif
                            </div>
                        </div>

                        <!-- Course Hero -->
                        <div class="course-hero" data-aos="fade-up" data-aos-delay="300">
                            <div class="hero-content">

                                <h1>{{ $course->title }}</h1>

                                <div class="course-meta d-flex flex-wrap gap-3 mb-3">
                                    <span><i class="bi bi-collection"></i> {{ $course->modules->count() }} modules •
                                        {{ $course->projects->count() }} projects</span>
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
                        </div><!-- End Course Hero -->

                        <!-- Course Navigation Tabs -->
                        <div class="course-nav-tabs" data-aos="fade-up" data-aos-delay="400">
                            <ul class="nav nav-tabs" id="course-detailsCourseTab" role="tablist">
                                <li class="nav-item">
                                    <button class="nav-link" id="course-detailsoverview-tab" data-bs-toggle="tab"
                                        data-bs-target="#course-detailsoverview" type="button" role="tab">
                                        <i class="bi bi-layout-text-window-reverse"></i>
                                        Overview
                                    </button>
                                </li>
                                <li class="nav-item">
                                    <button class="nav-link active" id="course-detailscurriculum-tab" data-bs-toggle="tab"
                                        data-bs-target="#course-detailscurriculum" type="button" role="tab">
                                        <i class="bi bi-list-ul"></i>
                                        Curriculum
                                    </button>
                                </li>
                                <li class="nav-item">
                                    <button class="nav-link" id="course-detailsleaderboard-tab" data-bs-toggle="tab"
                                        data-bs-target="#course-detailsleaderboard" type="button" role="tab">
                                        <i class="bi bi-trophy"></i>
                                        Leaderboard
                                    </button>
                                </li>
                            </ul>

                            <div class="tab-content" id="course-detailsCourseTabContent">

                                <!-- Overview Tab -->
                                <div class="tab-pane fade" id="course-detailsoverview" role="tabpanel">

                                    <div class="overview-section">
                                        <h3>Course Description</h3>
                                        <p>{!! nl2br(e($course->full_description)) !!}</p>
                                    </div>

                                </div><!-- End Overview Tab -->

                                <!-- Curriculum Tab -->
                                <div class="tab-pane fade show active" id="course-detailscurriculum" role="tabpanel">

                                    <div class="curriculum-overview">
                                        <div class="curriculum-stats">
                                            <div class="stat">
                                                <i class="bi bi-journals"></i>
                                                <span>{{ $course->modules->count() }} Sections</span>
                                            </div>
                                            <div class="stat">
                                                <i class="bi bi-tools"></i>
                                                <span>{{ $course->projects->count() }} Projects</span>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="accordion" id="curriculumAccordion">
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

                                                    <div id="module{{ $module->id }}"
                                                        class="accordion-collapse collapse"
                                                        data-bs-parent="#curriculumAccordion">
                                                        <div class="accordion-body">
                                                            <div class="lessons-list">
                                                                @foreach ($module->topics as $topic)
                                                                    @php
                                                                        $isCompleted = in_array(
                                                                            $topic->id,
                                                                            $completedTopicIds,
                                                                        );
                                                                    @endphp
                                                                    <div class="lesson">
                                                                        @if ($isCompleted)
                                                                            <i
                                                                                class="bi bi-check-circle"style="color: green"></i><a
                                                                                href="{{ route('student.topic', $topic->id) }}"
                                                                                class="lesson-title">{{ $topic->title }}</a>
                                                                        @else
                                                                            <i class="bi bi-lock"></i><a
                                                                                class="lesson-title">{{ $topic->title }}</a>
                                                                        @endif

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
                                                @php
                                                    $isProjectCompleted = in_array($project->id, $completedProjectIds);
                                                @endphp

                                                <div class="accordion-item curriculum-module project-item">
                                                    <div class="project-row">

                                                        @if ($isProjectCompleted)
                                                            <a href="{{ route('student.project', $project->id) }}"
                                                                class="project-link">
                                                                <i
                                                                    class="bi bi-check-circle"style="color: green"></i>&nbsp;&nbsp;
                                                                <span class="module-title">
                                                                    Project {{ $project->order }} | {{ $project->title }}
                                                                </span>
                                                            </a>
                                                        @else
                                                            <div class="project-link locked">
                                                                <i class="bi bi-lock"></i>&nbsp;&nbsp;
                                                                <span class="module-title">
                                                                    Project {{ $project->order }} | {{ $project->title }}
                                                                </span>
                                                            </div>
                                                        @endif

                                                    </div>
                                                </div>
                                            @endforeach

                                        </div>
                                    </div>

                                </div><!-- End Curriculum Tab -->

                                <!-- Leaderboard Tab -->
                                <div class="tab-pane fade" id="course-detailsleaderboard" role="tabpanel">
                                    <div class="overview-section">
                                        <h3>Top Performers</h3>
                                        <p class="mb-4">See how you rank against other students in this course</p>
                                    </div>

                                    <!-- Leaderboard List -->
                                    <div class="leaderboard-list">
                                        @forelse($leaderboard as $index => $user)
                                            <div class="leaderboard-item"
                                                @if ($user->id == Auth::id()) style="border: 2px solid var(--accent-color); background: color-mix(in srgb, var(--accent-color), transparent 95%);" @endif>
                                                <div class="leaderboard-rank">{{ $index + 1 }}</div>
                                                @if ($user->profile_picture)
                                                    <img src="{{ asset('general/img/person/students/' . $user->profile_picture) }}"
                                                        alt="Student" class="leaderboard-avatar">
                                                @else
                                                    <div class="d-flex align-items-center justify-content-center rounded-circle bg-secondary text-white leaderboard-avatar"
                                                        style="font-weight: 600; font-size: 1.2rem;">
                                                        {{ substr($user->name, 0, 2) }}
                                                    </div>
                                                @endif
                                                <div class="leaderboard-info">
                                                    <div class="leaderboard-name">{{ $user->name }} @if ($user->id == Auth::id())
                                                            (You)
                                                        @endif
                                                    </div>

                                                </div>
                                                <div class="leaderboard-xp">{{ $user->student->total_xp ?? 0 }} XP</div>
                                            </div>
                                        @empty
                                            <p class="text-muted text-center">No students on the leaderboard yet.</p>
                                        @endforelse
                                    </div>
                                </div><!-- End Leaderboard Tab -->

                            </div>
                        </div><!-- End Course Navigation Tabs -->
                    </div>

                </div>

            </div>

        </section><!-- /Course Details Section -->


    </main>
@endsection
