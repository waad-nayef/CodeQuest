@extends('layouts.admin')
@section('title', 'Code Quest | Courses')

@section('content')
    <main class="app-main" style="overflow:auto;">
        <div class="app-content-header">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-sm-6">
                        <h3 class="mb-0">Courses</h3>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-end">
                            <li class="breadcrumb-item">
                                <a href="{{ route('admin.dashboard') }}">Home</a>
                            </li>
                            <li class="breadcrumb-item active">Courses</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        <div class="app-content">
            <div class="container-fluid">
                <div class="card mb-4">
                    <div class="card-header" style="display:flex;gap:50px;align-items:center;">
                        <h3 class="card-title">Code Quest Courses</h3>
                    </div>

                    <div class="card-body p-0">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Course</th>
                                    <th>Instructor</th>
                                    <th>Visibility</th>
                                    <th>Enrollments</th>
                                    <th>Modules</th>
                                    <th>Projects</th>
                                    <th>Completions</th>
                                    <th>Created At</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($courses as $index => $course)
                                    <tr class="align-middle">
                                        <td>{{ $index + 1 }}.</td>
                                        <td>{{ $course->title }}</td>
                                        <td>{{ $course->instructor->name ?? '—' }}</td>
                                        <td>{{ $course->is_public ? 'Public' : 'Private' }}</td>
                                        <td>{{ $course->enrollments_count }}</td>
                                        <td>{{ $course->modules_count }}</td>
                                        <td>{{ $course->projects_count }}</td>
                                        <td>{{ $course->completion_rate }}%</td>
                                        <td>{{ $course->created_at->format('jS M Y') }}</td>
                                        <td>
                                            <a class="badge rounded-pill text-bg-danger"
                                                onclick="confirmDelete({{ $course->id }}, '{{ $course->title }}')">
                                                Delete
                                            </a>

                                            <form id="delete-course-{{ $course->id }}"
                                                action="{{ route('admin.courses.destroy', $course->id) }}" method="POST"
                                                style="display:none;">
                                                @csrf
                                                @method('DELETE')
                                            </form>

                                            <a href="{{ route('course-details', $course->id) }}"
                                                class="badge rounded-pill text-bg-info">
                                                Info
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="10" class="text-center py-4">
                                            No courses found
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection

@push('scripts')
    <script>
        function confirmDelete(courseId, courseTitle) {
            if (confirm(`Are you sure you want to delete "${courseTitle}"?`)) {
                document.getElementById(`delete-course-${courseId}`).submit();
            }
        }
    </script>
@endpush
