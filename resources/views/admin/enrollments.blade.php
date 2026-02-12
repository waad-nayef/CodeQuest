@extends('layouts.admin')
@section('title', 'Code Quest | Enrollments')

@section('content')
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-6">
                    <h3 class="mb-0">Total Enrollments</h3>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-end">
                        <li class="breadcrumb-item">
                            <a href="{{ route('admin.dashboard') }}">Home</a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">Enrollments</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="app-content">
        <div class="container-fluid">
            <div class="card mb-4">
                <div class="card-header">
                    <h3 class="card-title">Code Quest Enrollments</h3>
                </div>

                <div class="card-body p-0">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th style="width:10px">#</th>
                                <th>Student</th>
                                <th>Course</th>
                                <th>Completion</th>
                                <th>Progress</th>
                                <th>Modules Completed</th>
                                <th>Projects Completed</th>
                                <th>Enrolled at</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($enrollments as $index => $enrollment)
                                @if($enrollment->user && $enrollment->course)
                                    <tr class="align-middle">
                                        <td>{{ $index + 1 }}.</td>
                                        <td>{{ $enrollment->user->name }}</td>
                                        <td>{{ $enrollment->course->title }}</td>
                                        <td>
                                            <span class="badge text-bg-success">
                                                {{ $enrollment->completion_rate }}%
                                            </span>
                                        </td>
                                        <td>
                                            <div class="progress progress-xs">
                                                <div class="progress-bar text-bg-success"
                                                     style="width: {{ $enrollment->completion_rate }}%">
                                                </div>
                                            </div>
                                        </td>
                                        <td>{{ $enrollment->modules_completed }}</td>
                                        <td>{{ $enrollment->projects_completed }}</td>
                                        <td>{{ $enrollment->created_at->format('jS M Y') }}</td>
                                        <td>
                                            <span class="badge rounded-pill text-bg-danger"
                                                onclick="confirmUnenroll(
                                                    '{{ $enrollment->user->name }}',
                                                    '{{ $enrollment->course->title }}'
                                                )">
                                                Unenroll
                                            </span>
                                        </td>
                                    </tr>
                                @endif
                            @empty
                                <tr>
                                    <td colspan="9" class="text-center py-4">
                                        No enrollments found
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    function confirmUnenroll(userName, courseName) {
        Swal.fire({
            title: 'Unenroll ' + userName + ' from ' + courseName + '?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Unenroll',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                // window.location.href = '#';
            }
        });
    }
</script>
@endpush