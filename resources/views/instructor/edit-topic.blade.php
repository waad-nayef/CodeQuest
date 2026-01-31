@extends('layouts.instructor')
@section('title', 'Code Quest | ' . ($topic ? 'Edit Topic' : 'Create New Topic'))
@section('content')
    <main class="main">

        <!-- Page Title -->
        <div class="page-title light-background">
            <div class="container d-lg-flex justify-content-between align-items-center">
                <h1 class="mb-2 mb-lg-0">
                    {{ $topic ? 'Edit Topic: ' . $topic->title : 'Create New Topic' }}
                </h1>
                <nav class="breadcrumbs">
                    <ol>
                        <li><a href="{{ route('instructor.home') }}">Home</a></li>
                        <li><a
                                href="{{ route('instructor.edit-course', ['id' => $topic ? $topic->module->course_id : \App\Models\Module::find($moduleId)->course_id ?? '']) }}">Edit
                                Course</a></li>
                        <li class="current">{{ $topic ? 'Edit Topic' : 'Create Topic' }}</li>
                    </ol>
                </nav>
            </div>
        </div>
        <!-- End Page Title -->

        <section class="section">
            <div class="container">

                <form id="topicForm" action="{{ route('instructor.save-topic') }}" method="POST">
                    @csrf
                    <input type="hidden" name="topic_id" value="{{ $topic->id ?? '' }}">
                    <input type="hidden" name="module_id" value="{{ $moduleId ?? ($topic->module_id ?? '') }}">
                    <input type="hidden" name="content" id="hiddenContent">

                    <div class="row">
                        <div class="col-lg-12">

                            <div class="card shadow-sm border-0 mb-4">
                                <div class="card-body">
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Topic Title *</label>
                                        <input type="text" name="title" class="form-control form-control-lg"
                                            value="{{ $topic->title ?? '' }}" placeholder="Enter topic title" required>
                                    </div>
                                </div>
                            </div>

                            <div class="card shadow-sm border-0 mb-4">
                                <div class="card-header bg-white border-0 pt-4 px-4 pb-0">
                                    <h5 class="card-title fw-bold">Topic Content *</h5>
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
                                        <div class="editor-content" contenteditable="true" id="topicContent">
                                            {!! $topic->content ?? '<p>Start writing your topic content here...</p>' !!}
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>

                    </div>

                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="d-flex justify-content-end gap-2">
                                <a href="{{ route('instructor.edit-course', ['id' => $topic ? $topic->module->course_id : \App\Models\Module::find($moduleId)->course_id ?? '']) }}"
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
            const content = document.getElementById('topicContent').innerHTML;
            document.getElementById('hiddenContent').value = content;

            const form = document.getElementById('topicForm');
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
