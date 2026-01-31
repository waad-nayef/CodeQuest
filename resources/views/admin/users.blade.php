@extends('layouts.admin')
@section('title', 'Code Quest | Users')

@section('content')
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-6">
                    <h3 class="mb-0">Users</h3>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-end">
                        <li class="breadcrumb-item">
                            <a href="{{ route('admin.dashboard') }}">Home</a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">Users</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="app-content">
        <div class="container-fluid">
            <div class="card mb-4">
                <div class="card-header" style="display:flex;gap:50px;align-items:center;">
                    <h3 class="card-title">Code Quest Users</h3>
                    <div class="input-group" style="width:40%;align-self:flex-end;">
                        <input type="text" class="form-control" placeholder="Search for an user..." />
                        <span class="input-group-text">
                            <i class="fa-solid fa-magnifying-glass"></i>
                        </span>
                    </div>
                </div>

                <div class="card-body p-0">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th style="width:10px">#</th>
                                <th>Image</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th>Registered At</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($users as $index => $user)
                                <tr class="align-middle">
                                    <td>{{ $index + 1 }}.</td>
                                    <td>
                                        @php
                                            $path = 'general/img/person/students/';
                                            if ($user->role === 'instructor') {
                                                $path = 'general/img/person/instructors/';
                                            }
                                        @endphp

                                        <img src="{{ asset($path . $user->profile_picture) }}" width="50px"
                                            alt="User Image" />
                                    </td>
                                    <td>{{ $user->name }}</td>
                                    <td>{{ $user->email }}</td>
                                    <td>{{ ucfirst($user->role) }}</td>
                                    <td>{{ $user->created_at->format('jS M Y') }}</td>
                                    <td>
                                        @if ($user->role !== 'admin')
                                            <a class="badge rounded-pill text-bg-danger"
                                                onclick="confirmDelete('{{ $user->name }}')">
                                                Delete
                                            </a>
                                        @endif

                                        @if ($user->role === 'student')
                                            <a class="badge rounded-pill text-bg-info"
                                                href="{{ route('admin.student', $user->id) }}">
                                                Info
                                            </a>
                                        @elseif ($user->role === 'instructor')
                                            <a class="badge rounded-pill text-bg-info"
                                                href="{{ route('admin.instructor', $user->id) }}">
                                                Info
                                            </a>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-4">
                                        No users found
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
