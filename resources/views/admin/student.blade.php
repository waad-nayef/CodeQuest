@extends('layouts.admin')
@section('title', 'Code Quest | Student')

@section('content')
    <!-- Header -->
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-6">
                    <h3 class="mb-0">{{ $student->name }}</h3>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-end">
                        <li class="breadcrumb-item">
                            <a href="{{ route('admin.dashboard') }}">Home</a>
                        </li>
                        <li class="breadcrumb-item">
                            <a href="{{ route('admin.users') }}">Users</a>
                        </li>
                        <li class="breadcrumb-item active">Student</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <!-- Content -->
    <div class="app-content">
        <div class="container-fluid">
            <div class="row g-4">

                @include('admin.partials.user-card', ['user' => $student])

                <div class="col-md-8 col-lg-9">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">
                                {{ $student->name }}'s Registered Courses
                            </h3>
                        </div>

                        <div class="card-body p-0">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th style="width:10px">#</th>
                                        <th>Course</th>
                                        <th>Enrolled At</th>
                                        <th>XP</th>
                                        <th>Percentage</th>
                                        <th>Progress</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @forelse ($enrollments as $index => $enrollment)
                                        @php
                                            $percentage = $enrollment->progress_percentage;
                                            $color =
                                                $percentage >= 80
                                                    ? 'success'
                                                    : ($percentage >= 50
                                                        ? 'warning'
                                                        : 'danger');
                                        @endphp

                                        <tr class="align-middle">
                                            <td>{{ $index + 1 }}.</td>
                                            <td>{{ $enrollment->course->title }}</td>
                                            <td>{{ $enrollment->created_at->format('jS M Y') }}</td>
                                            <td>{{ $enrollment->xp_earned }}</td>

                                            <td>
                                                <span class="badge text-bg-{{ $color }}">
                                                    {{ $percentage }}%
                                                </span>
                                            </td>

                                            <td>
                                                <div class="progress progress-xs">
                                                    <div class="progress-bar text-bg-{{ $color }}"
                                                        style="width: {{ $percentage }}%">
                                                    </div>
                                                </div>
                                            </td>
                                        
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="text-center py-4">
                                                No enrolled courses
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection
