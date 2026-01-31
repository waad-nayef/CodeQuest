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

            @if ($resources->count())
                <section class="mb-5">
                    <h3>Resources</h3>

                    @foreach ($resources as $resource)
                        <div class="resource-card mb-2">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <strong>{{ $resource->title }}</strong>
                                    <div class="text-muted small">
                                        {{ strtoupper($resource->type) }}
                                    </div>
                                </div>

                                @if ($resource->type === 'file')
                                    <a href="{{ asset($resource->file_path) }}" class="btn btn-outline-secondary btn-sm"
                                        download>
                                        Download
                                    </a>
                                @else
                                    <a href="{{ $resource->file_path }}" class="btn btn-outline-secondary btn-sm"
                                        target="_blank">
                                        Open
                                    </a>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </section>
            @endif

            <section class="mb-5">
                <h3>Submit Your Project</h3>

                @if ($userSubmission)
                    <div class="alert alert-info">
                        <strong>Status:</strong> {{ ucfirst($userSubmission->status) }} <br>
                        <strong>GitHub:</strong>
                        <a href="{{ $userSubmission->github_url }}" target="_blank">
                            {{ $userSubmission->github_url }}
                        </a>
                    </div>
                @else
                    <form method="POST" action="{{ route('student.project.submit', $project->id) }}">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label">GitHub Repository URL</label>
                            <input type="url" name="github_url" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Notes (optional)</label>
                            <textarea name="notes" class="form-control" rows="3"></textarea>
                        </div>

                        <button class="btn btn-primary">
                            Submit Project
                        </button>
                    </form>
                @endif
            </section>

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
