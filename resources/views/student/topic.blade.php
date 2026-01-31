@extends('layouts.study')

@section('content')
    <main class="main">
        <div class="topic-content-wrapper">

            <div class="topic-header">
                <h1>{{ $topic->title }}</h1>
                <div class="topic-meta">
                    <div class="d-flex flex-wrap gap-3 align-items-center">
                        <div class="d-flex align-items-center gap-2">
                            <i class="bi bi-chevron-bar-expand"></i>
                            <span>{{ $topic->xp_points ?? 10 }} XP Points</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="topic-content">
                {!! $topic->content !!}
            </div>

            @if ($topic->questions && $topic->questions->count() > 0)
                <div class="questions-section mt-5">
                    <h2 class="mb-4">Check Your Understanding</h2>

                    @foreach ($topic->questions as $index => $question)
                        <div class="task-submission-section mt-5">
                            <div class="question-card">
                                <h2 class="mb-3">Quest: {{ $question->question_text }}</h2>
                                <div class="mb-4">
                                    <label for="task-input-{{ $question->id }}" class="form-label"
                                        style="font-weight: 600; color: var(--heading-color);">
                                        Your Solution
                                    </label>
                                    <textarea class="form-control" id="task-input-{{ $question->id }}" rows="5"
                                        style="padding: 0.75rem; border: 2px solid color-mix(in srgb, var(--default-color), transparent 85%); border-radius: 8px;"></textarea>
                                </div>
                                <div class="d-flex gap-3">
                                    <button class="btn btn-primary" onclick="simulateAIReview({{ $question->id }})">Review
                                        by AI</button>
                                </div>
                                <div class="mt-4" id="task-feedback-{{ $question->id }}" style="display: none;">
                                    <div class="alert alert-info">
                                        <strong>AI Feedback:</strong> Great job! Your solution looks correct.
                                        @if ($question->explanation)
                                            <hr>
                                            <strong>Expected Solution/Hint:</strong> {{ $question->explanation }}
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif

            <div class="completion-section" style="display: none;" id="completion-section">
                <div class="d-flex gap-3 justify-content-center">
                    @if ($nextTopic)
                        <a href="{{ route('student.topic', ['topic' => $nextTopic->id]) }}" class="btn btn-primary btn-lg">
                            Continue to Next Topic <i class="bi bi-arrow-right ms-2"></i>
                        </a>
                    @else
                        <a href="{{ route('student.enrolled-course-details', $course->id) }}"
                            class="btn btn-primary btn-lg">
                            Back to Course <i class="bi bi-arrow-right ms-2"></i>
                        </a>
                    @endif
                    <button class="btn btn-outline-secondary btn-lg"
                        onclick="window.scrollTo({top: 0, behavior: 'smooth'})">
                        <i class="bi bi-arrow-up me-2"></i>Review This Topic
                    </button>
                </div>
            </div>

            <footer class="d-flex justify-content-between mt-5 pt-4 border-top">
                @if ($previousTopic)
                    <a href="{{ route('student.topic', ['topic' => $previousTopic->id]) }}"
                        class="btn btn-outline-secondary">
                        <i class="bi bi-chevron-left me-2"></i>Previous
                    </a>
                @else
                    <a class="btn btn-outline-secondary" disabled>
                        <i class="bi bi-chevron-left me-2"></i>Previous
                    </a>
                @endif

                @if ($nextTopic)
                    <a href="{{ route('student.topic', ['topic' => $nextTopic->id, 'complete' => 1]) }}"
                        class="btn btn-outline-secondary">
                        Next <i class="bi bi-chevron-right me-2"></i>
                    </a>
                @endif


            </footer>

        </div>

    </main>
@endsection

@push('scripts')
    <script>
        const themeToggle = document.getElementById('theme-toggle');
        const htmlElement = document.documentElement;

        if (themeToggle) {
            const currentTheme = localStorage.getItem('theme') || 'light';

            if (currentTheme === 'dark') {
                htmlElement.classList.add('dark-mode');
                themeToggle.querySelector('i')
                    .classList.replace('bi-moon-stars', 'bi-sun');
            }

            themeToggle.addEventListener('click', () => {
                htmlElement.classList.toggle('dark-mode');

                const icon = themeToggle.querySelector('i');
                const isDark = htmlElement.classList.contains('dark-mode');

                icon.classList.toggle('bi-sun', isDark);
                icon.classList.toggle('bi-moon-stars', !isDark);

                localStorage.setItem('theme', isDark ? 'dark' : 'light');
            });
        }
    </script>

    </script>
@endpush
