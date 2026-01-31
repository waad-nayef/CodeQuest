@extends('layouts.student')

@section('title', 'Measurements | ' . $user->name)

@section('content')

    <main class="main">

        <div class="page-title light-background">
            <div class="container d-lg-flex justify-content-between align-items-center">
                <h1 class="mb-2 mb-lg-0">My Profile</h1>
                <nav class="breadcrumbs">
                    <ol>
                        <li><a href="{{ route('student.home') }}">Home</a></li>
                        <li class="current">My Profile</li>
                    </ol>
                </nav>
            </div>
        </div>

        <section id="instructor-profile" class="instructor-profile section">

            <div class="container" data-aos="fade-up" data-aos-delay="100">

                <div class="row">

                    <div class="col-lg-12">
                        <div class="instructor-hero-banner" data-aos="zoom-out" data-aos-delay="200">
                            <div class="hero-background">
                                <img src="{{ asset('general/img/bg/showcase-4.webp') }}" alt="Background" class="img-fluid">
                                <div class="hero-overlay"></div>
                            </div>
                            <div class="hero-content">
                                <div class="instructor-avatar">
                                    @if ($user->profile_picture)
                                        <img src="{{ asset('general/img/person/students/' . $user->profile_picture) }}"
                                            alt="Profile" class="rounded-circle"
                                            style="width: 120px; height: 120px; object-fit: cover; border: 4px solid white;">
                                    @else
                                        <div class="d-flex align-items-center justify-content-center rounded-circle bg-primary text-white"
                                            style="width: 120px; height: 120px; font-weight: 700; font-size: 3rem; border: 4px solid white;">
                                            {{ substr($user->name, 0, 2) }}
                                        </div>
                                    @endif
                                </div>
                                <div class="instructor-info">
                                    <h2>{{ $user->name }}</h2>
                                    <p class="title">{{ $user->headline ?? 'Student' }}</p>
                                    <div class="credentials">
                                        <span class="credential">Member since {{ $user->created_at->format('M Y') }}</span>
                                        <span
                                            class="credential">{{ $enrollments->count() }}
                                            Courses Enrolled</span>
                                        <span class="credential">{{ $student->total_xp ?? 0 }} Total XP</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

                <div class="row gy-5 mt-3">

                    <div class="col-lg-12">
                        <div class="content-tabs" data-aos="fade-right" data-aos-delay="300">
                            <div class="about-content">

                                @if (session('success'))
                                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                                        {{ session('success') }}
                                        <button type="button" class="btn-close" data-bs-dismiss="alert"
                                            aria-label="Close"></button>
                                    </div>
                                @endif

                                @if ($errors->any())
                                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                        <ul class="mb-0">
                                            @foreach ($errors->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                        <button type="button" class="btn-close" data-bs-dismiss="alert"
                                            aria-label="Close"></button>
                                    </div>
                                @endif

                                <form action="{{ route('student.profile.update') }}" method="POST"
                                    enctype="multipart/form-data">
                                    @csrf
                                    <div class="bio-section"
                                        style="background-color: var(--surface-color); padding: 30px; border-radius: 15px; box-shadow: 0 5px 20px color-mix(in srgb, var(--default-color), transparent 90%); margin-bottom: 25px;">
                                        <h4>Profile Picture</h4>
                                        <div class="d-flex align-items-center gap-4">
                                            <div class="d-flex align-items-center justify-content-center rounded-circle bg-primary text-white"
                                                style="width: 100px; height: 100px; font-weight: 700; font-size: 2.5rem; overflow: hidden;">
                                                @if ($user->profile_picture)
                                                    <img src="{{ asset('general/img/person/students/' . $user->profile_picture) }}"
                                                        alt="Profile"
                                                        style="width: 100%; height: 100%; object-fit: cover;">
                                                @else
                                                    {{ substr($user->name, 0, 2) }}
                                                @endif
                                            </div>
                                            <div>
                                                <input type="file" 
                                                    class="form-control mb-2 @error('profile_picture') is-invalid @enderror"
                                                    id="profilePicture" name="profile_picture" accept="image/*">
                                                <small class="text-muted">Upload a new profile picture</small>
                                                @error('profile_picture')
                                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>

                                    <div class="bio-section"
                                        style="background-color: var(--surface-color); padding: 30px; border-radius: 15px; box-shadow: 0 5px 20px color-mix(in srgb, var(--default-color), transparent 90%); margin-bottom: 25px;">
                                        <h4>Basic Information</h4>

                                        <div class="mb-3">
                                            <label class="form-label">Full Name</label>
                                            <input type="text"
                                                class="form-control @error('name') is-invalid @enderror"
                                                name="name" value="{{ old('name', $user->name) }}"
                                                placeholder="Enter your full name">
                                            @error('name')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label">Email</label>
                                            <input type="email" class="form-control" value="{{ $user->email }}"
                                                placeholder="Enter your email" disabled readonly>
                                            <small class="text-muted">Email cannot be changed directly.</small>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label">Headline</label>
                                            <input type="text"
                                                class="form-control @error('headline') is-invalid @enderror"
                                                name="headline" value="{{ old('headline', $user->headline) }}"
                                                placeholder="e.g. Aspiring Developer">
                                            @error('headline')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="bio-section"
                                        style="background-color: var(--surface-color); padding: 30px; border-radius: 15px; box-shadow: 0 5px 20px color-mix(in srgb, var(--default-color), transparent 90%); margin-bottom: 25px;">
                                        <h4>Change Password</h4>

                                        <div class="mb-3">
                                            <label class="form-label">Current Password</label>
                                            <input type="password"
                                                class="form-control @error('current_password') is-invalid @enderror"
                                                name="current_password" placeholder="Enter your current password"
                                                autocomplete="current-password">
                                            @error('current_password')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label">New Password</label>
                                            <input type="password"
                                                class="form-control @error('new_password') is-invalid @enderror"
                                                name="new_password" placeholder="Enter your new password"
                                                autocomplete="new-password">
                                            <small class="text-muted">Password must be at least 8 characters
                                                long</small>
                                            @error('new_password')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label">Confirm New Password</label>
                                            <input type="password"
                                                class="form-control @error('new_password_confirmation') is-invalid @enderror"
                                                name="new_password_confirmation"
                                                placeholder="Confirm your new password"
                                                autocomplete="new-password">
                                            @error('new_password_confirmation')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="d-flex gap-2">
                                        <button type="submit" class="btn btn-primary">
                                            <i class="bi bi-check-circle me-2"></i>Save Changes
                                        </button>
                                        <a href="{{ route('student.home') }}" class="btn btn-outline-secondary">
                                            <i class="bi bi-x-circle me-2"></i>Cancel
                                        </a>
                                    </div>
                                </form>
                            </div>
                        </div>

                    </div>

                </div>

        </section>

    </main>

@endsection