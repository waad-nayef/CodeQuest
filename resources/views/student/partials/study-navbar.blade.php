<nav class="project-navbar mb-4">
    <div class="container">
        <div class="row align-items-center g-3">

            <div class="col-md-3">
                <a href="{{ route('student.enrolled-course-details', $course->id) }}"
                   class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-arrow-left me-2"></i>Back to Course
                </a>
            </div>

            <div class="col-md-6 text-center">
                <div class="project-progress-indicator">
                    <div class="text-muted small mb-1">
                        Topic {{ $topic->order ?? '' }}
                    </div>
                </div>
            </div>

            <div class="col-md-3 d-flex justify-content-end">
                <button class="btn btn-outline-secondary btn-sm"
                        id="theme-toggle"
                        title="Toggle Dark / Light">
                    <i class="bi bi-moon-stars"></i>
                </button>
            </div>

        </div>
    </div>
</nav>
