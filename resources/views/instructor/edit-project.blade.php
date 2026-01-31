@extends('layouts.instructor')
@section('title', 'Code Quest | Edit Project')
@section('content')

    <main class="main">

        <!-- Page Title -->
        <div class="page-title light-background">
            <div class="container d-lg-flex justify-content-between align-items-center">
                <h1 class="mb-2 mb-lg-0">
                    {{ $project ? 'Edit Project: ' . $project->title : 'Create New Project' }}
                </h1>
                <nav class="breadcrumbs">
                    <ol>
                        <li><a href="{{ route('instructor.home') }}">Home</a></li>
                        <li><a
                                href="{{ route('instructor.edit-course', ['id' => $project ? $project->course_id : $courseId ?? '']) }}">Edit
                                Course</a></li>
                        <li class="current">{{ $project ? 'Edit Project' : 'Create Project' }}</li>
                    </ol>
                </nav>
            </div>
        </div>
        <!-- End Page Title -->

        <section class="section">
            <div class="container">

                <form id="projectForm" action="{{ route('instructor.save-project') }}" method="POST"
                    enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="project_id" value="{{ $project->id ?? '' }}">
                    <input type="hidden" name="course_id" value="{{ $courseId ?? ($project->course_id ?? '') }}">
                    <input type="hidden" name="description" id="hiddenDescription">

                    <div class="row">
                        <div class="col-lg-12">

                            <!-- Project Basic Info -->
                            <div class="card shadow-sm border-0 mb-4">
                                <div class="card-body">
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Project Title *</label>
                                        <input type="text" name="title" class="form-control form-control-lg"
                                            value="{{ $project->title ?? '' }}" placeholder="Enter project title" required>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <label class="form-label fw-bold">Estimated Time (Hours)</label>
                                            <input type="number" name="estimated_hours" class="form-control"
                                                value="{{ $project->estimated_hours ?? 1 }}" min="1">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label fw-bold">Difficulty *</label>
                                            <select name="difficulty" class="form-select" required>
                                                <option value="beginner" @selected(($project->difficulty ?? '') === 'beginner')>Beginner</option>
                                                <option value="intermediate" @selected(($project->difficulty ?? '') === 'intermediate')>Intermediate
                                                </option>
                                                <option value="advanced" @selected(($project->difficulty ?? '') === 'advanced')>Advanced</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Project Instructions -->
                            <div class="card shadow-sm border-0 mb-4">
                                <div class="card-header bg-white border-0 pt-4 px-4 pb-0">
                                    <h5 class="card-title fw-bold">Project Instructions *</h5>
                                </div>
                                <div class="card-body">
                                    <div class="editor-container">
                                        <div class="editor-toolbar">
                                            <button type="button" class="editor-btn fw-bold" onclick="formatDoc('bold')"
                                                title="Bold">B</button>
                                            <button type="button" class="editor-btn fst-italic"
                                                onclick="formatDoc('italic')" title="Italic">I</button>
                                            <div class="vr mx-1"></div>
                                            <button type="button" class="editor-btn"
                                                onclick="formatDoc('formatBlock','h2')" title="Heading 2">H2</button>
                                            <button type="button" class="editor-btn"
                                                onclick="formatDoc('formatBlock','h3')" title="Heading 3">H3</button>
                                            <div class="vr mx-1"></div>
                                            <button type="button" class="editor-btn"
                                                onclick="formatDoc('insertUnorderedList')" title="Bullet List"><i
                                                    class="bi bi-list-ul"></i></button>
                                            <button type="button" class="editor-btn"
                                                onclick="formatDoc('insertOrderedList')" title="Numbered List"><i
                                                    class="bi bi-list-ol"></i></button>
                                        </div>
                                        <div class="editor-content" contenteditable="true" id="projectContent">
                                            {!! $project->description ?? '<p>Start writing project instructions here...</p>' !!}
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>


                    </div>

                    <!-- Action Buttons at Bottom -->
                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="d-flex justify-content-end gap-2">
                                <a href="{{ route('instructor.edit-course', ['id' => $project ? $project->course_id : $courseId ?? '']) }}"
                                    class="btn btn-outline-secondary btn-lg">
                                    <i class="bi bi-x-circle me-2"></i>Cancel
                                </a>
                                <button type="button" class="btn btn-primary btn-lg" onclick="submitForm()">
                                    <i class="bi bi-save me-2"></i>Save Changes
                                </button>
                            </div>
                        </div>
                    </div>

                </form>

            </div>
        </section>

    </main>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        function formatDoc(cmd, value) {
            document.execCommand(cmd, false, value);
        }

        function submitForm() {
            const description = document.getElementById('projectContent').innerHTML;
            document.getElementById('hiddenDescription').value = description;

            const form = document.getElementById('projectForm');
            if (!form.checkValidity()) {
                form.reportValidity();
                return;
            }

            Swal.fire({
                title: 'Saving...',
                didOpen: () => {
                    Swal.showLoading()
                }
            });

            form.submit();
        }
    </script>
@endpush
