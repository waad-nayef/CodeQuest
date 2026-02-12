@extends('layouts.admin')
@section('title', 'Code Quest | Instructor')

@section('content')
    <!--begin::App Content Header-->
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-6">
                    <h3 class="mb-0">{{ $instructor->name }}</h3>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-end">
                        <li class="breadcrumb-item">
                            <a href="{{ route('admin.dashboard') }}">Home</a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">
                            Instructor
                        </li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    <!--end::App Content Header-->

    <!--begin::App Content-->
    <div class="app-content">
        <div class="container-fluid">
            <div class="row g-4">
                <!-- User Card Column -->
               @include('admin.partials.user-card', ['user' => $instructor])

                <!-- Courses Table Column -->
                <div class="col-md-8 col-lg-9">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">
                                {{ $instructor->name }}'s Created Courses
                            </h3>
                        </div>

                        <div class="card-body p-0">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th style="width:10px">#</th>
                                        <th>Title</th>
                                        <th>Enrollments</th>
                                        <th>Created At</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @forelse ($courses as $index => $course)
                                        <tr class="align-middle">
                                            <td>{{ $index + 1 }}.</td>

                                            <td>{{ $course->title }}</td>


                                            <td>{{ $course->enrollments_count }}</td>

                                            

                                            <td>{{ $course->created_at->format('jS M Y') }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="8" class="text-center py-4">
                                                No courses created yet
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
