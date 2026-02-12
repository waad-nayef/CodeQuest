@extends('layouts.study')

@section('content')
    <main class="main">
        <div class="project-content-wrapper">

            <div class="project-header mb-4">
                <h1>{{ $project->title }}</h1>

                <div class="d-flex flex-wrap gap-3 mt-2">
                    <span class="badge bg-light text-dark">
                        {{ ucfirst($project->difficulty) }}
                    </span>

                    <span class="badge bg-light text-dark">
                        {{ $project->xp_points }} XP
                    </span>

                    @if ($userSubmission)
                        <span
                            class="badge 
                        {{ $userSubmission->status === 'approved' ? 'bg-success' : 'bg-warning' }}">
                            {{ ucfirst($userSubmission->status) }}
                        </span>
                    @endif
                </div>
            </div>

            <section class="mb-5">
                <h3>Project Description</h3>
                <p>{{ $project->description }}</p>
            </section>
            @if ($instructions->count())
                <section class="mb-5">
                    <h3>Instructions</h3>

                    @foreach ($instructions as $step)
                        <div class="step-card mb-3">
                            <div class="d-flex gap-3">
                                <span class="step-number">{{ $step->order }}</span>
                                <div>
                                    <p class="mb-0">
                                        {{ $step->instruction }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </section>
            @endif

            <footer class="d-flex justify-content-between mt-5 pt-4 border-top">
                <a class="btn btn-outline-secondary" href="{{ url()->previous() }}">
                    Previous
                </a>

                <a class="btn btn-primary" href="{{ route('student.enrolled-course-details', $course->id) }}">
                    Back to Course
                </a>
            </footer>

        </div>
    </main>
@endsection
