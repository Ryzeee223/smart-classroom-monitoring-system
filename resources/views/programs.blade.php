<!DOCTYPE html>
<html lang="en">
<head>
    @include('partials.favicon')
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    @vite(['resources/sass/app.scss', 'resources/js/bootstrap-vendor.js'])

    <title>RFInsiDe - Course</title>
</head>
<body>
    @include('sidebar')

    <style>
        /* match dashboard-admin layout so sidebar occupies its space */
        .app-shell{display:flex;}
        .app-shell__content{flex:1; min-width:0; margin-left:260px;}
        .programs-page .btn-primary { color: #fff; }
        .programs-page .btn-outline-secondary { color: #344256; }
        .programs-page .btn-outline-danger { color: #b02a37; }
        body[data-theme="dark"] .programs-page .list-group-item {
            --bs-list-group-bg: #1f2937;
            --bs-list-group-color: #edf2f7;
            --bs-list-group-border-color: rgba(148, 163, 184, 0.18);
            background: #1f2937;
            color: #edf2f7;
        }
        body[data-theme="dark"] .programs-page .btn-outline-secondary {
            background: rgba(46,111,181,0.2);
            border-color: rgba(125,211,252,0.55);
            color: #e0f2fe;
        }
        body[data-theme="dark"] .programs-page .btn-outline-secondary:hover {
            background: rgba(46,111,181,0.38);
            color: #fff;
        }
        body[data-theme="dark"] .programs-page .btn-outline-danger {
            background: rgba(190,24,93,0.16);
            border-color: rgba(251,113,133,0.55);
            color: #fecdd3;
        }
        body[data-theme="dark"] .programs-page .btn-outline-danger:hover {
            background: rgba(190,24,93,0.32);
            color: #fff;
        }
        @media (max-width: 767.98px){
            .app-shell__content{margin-left:0;}
        }
    </style>

    <div class="app-shell">
    <main class="app-shell__content programs-page container mt-4 mb-5 p-4 gap-4">  
        @include('partials.feedback-modal')
        <div class="row">
            <div class="col-12 col-lg-6 mb-4">
                <div class="card shadow">
                  
                    <div class="card-header">
                        
                        <!-- create -->
                        <h3 class="card-title mb-0">Add New Course</h3>
                    </div>
                    <div class="card-body">
                         
<form id="createProgramForm" data-review-type="program" method="POST" action="{{ route('programs.store') }}">

    @php
        $currentUser = \App\Models\User::find(session('user_id'));
        $currentCollegeId = $currentUser?->college_id;
    @endphp

    <input type="hidden" name="college_id" value="{{ $currentCollegeId }}">

    @php
        $currentCollege = null;
        if ($currentCollegeId) {
            $currentCollege = \App\Models\college::find($currentCollegeId);
        }
        $currentCollegeName = $currentCollege?->college_name ?? '';
    @endphp

    <div class="mb-3">
        <label for="college_id" class="form-label">College</label>
        <select class="form-select" id="college_id_display" disabled>
            <option value="" selected>
                {{ $currentCollegeName ?: ('Assigned college ID: ' . $currentCollegeId) }}
            </option>
        </select>
        {{-- actual value sent to backend --}}
        <input type="hidden" name="college_id" value="{{ $currentCollegeId }}">
    </div>

    <div class="mb-3">
        <label for="program_abbr" class="form-label">Course Abbreviation</label>
        <input type="text" class="form-control" id="program_abbr" name="program_abbr" value="{{ old('program_abbr') }}" placeholder="e.g., BSCS, BSED" required>
    </div>

    <div class="mb-3">
        <label for="program_name" class="form-label">Course Name</label>
        <input type="text" class="form-control" id="program_name" name="program_name" value="{{ old('program_name') }}" placeholder="e.g., Bachelor of Science in Computer Science" required>
    </div>

    <div class="mb-3">
        <label for="description" class="form-label">Description</label>
        <textarea class="form-control" id="description" name="description" rows="3" placeholder="Brief description of the course">{{ old('description') }}</textarea>
    </div>

    @csrf
    <button type="submit" class="btn btn-primary">Save Course</button>
                        </form>
                    </div>
                </div>
            </div>
            <div class="col-12 col-lg-6 mb-4">
                <!-- list -->
                <div class="card shadow">
                    <div class="card-header">
                        <h3 class="card-title mb-0">Existing Courses</h3>
                    </div>
                    <div class="card-body">
                        <p>List of Course currently in the system.</p>
                        <ul class="list-group list-group-flush">
@forelse($programs as $program)
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <div>
                                    <strong>{{ $program->program_abbr }}</strong> - <strong>{{ $program->program_name }}</strong>
                                    @if($program->description)<br><small>{{ $program->description }}</small>@endif
                                </div>
                                <div class="d-flex flex-column gap-1">
                                    <a class="btn btn-sm btn-outline-secondary btn-edit" href="{{ route('programs.edit', $program->id) }}" title="Edit" aria-label="Edit">✏️</a>
                                    <form method="POST" action="{{ route('programs.archive', $program->id) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger fw-semibold" title="Archive" aria-label="Archive" onclick="return confirm('Archive this program?')">🗑</button>
                                    </form>
                                </div>
                            </li>
@empty
                            <li class="list-group-item text-muted">No Course yet.</li>
@endforelse
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <div class="row mt-4">
            <div class="col-12">
                <div class="card shadow">
                    <div class="card-header">
                        <h3 class="card-title mb-0">Assign Classes</h3>
                    </div>
                    <div class="card-body">
                        <form id="createClassForm" data-review-type="class" method="POST" action="{{ route('programs.classes.store') }}">
                            @csrf
                            <div class="row g-3 align-items-end">
                                <div class="col-12 col-md-4">
                                    <label for="class_program_id" class="form-label">Program</label>
                                    <select id="class_program_id" name="program_id" class="form-select" required>
                                        <option value="">Select a program</option>
                                        @foreach($programs as $program)
                                            <option value="{{ $program->id }}" @selected(old('program_id') == $program->id)>
                                                {{ $program->program_abbr }} - {{ $program->program_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-12 col-sm-4 col-md-2">
                                    <label for="class_year_level" class="form-label">Year</label>
                                    <select id="class_year_level" name="year_level" class="form-select" required>
                                        <option value="">Select year</option>
                                        @foreach([1, 2, 3, 4] as $year)
                                            <option value="{{ $year }}" @selected(old('year_level') == $year)>{{ $year }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-12 col-sm-4 col-md-2">
                                    <label for="class_section" class="form-label">Section</label>
                                    <select id="class_section" name="section" class="form-select" required>
                                        <option value="">Select section</option>
                                        @foreach(['A', 'B', 'C', 'D', 'E', 'F', 'G', 'H', 'I', 'J'] as $section)
                                            <option value="{{ $section }}" @selected(old('section') === $section)>{{ $section }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-12 col-sm-4 col-md-2">
                                    <label for="class_count" class="form-label">Class Count</label>
                                    <input id="class_count" name="class_count" type="number" min="0" step="1" class="form-control" value="{{ old('class_count') }}" required>
                                </div>
                                <div class="col-12 col-md-2">
                                    <button type="submit" class="btn btn-primary w-100" @disabled($programs->isEmpty())>Save Class</button>
                                </div>
                            </div>
                        </form>

                        <div class="table-responsive mt-4">
                            <table class="table table-sm table-striped align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th>Program</th>
                                        <th>Year</th>
                                        <th>Section</th>
                                        <th class="text-end">Class Count</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($assignedClasses as $classAssignment)
                                        <tr>
                                            <td>{{ $classAssignment->program?->program_abbr ?? 'Program unavailable' }}</td>
                                            <td>{{ $classAssignment->year_level }}</td>
                                            <td>{{ $classAssignment->section }}</td>
                                            <td class="text-end">{{ $classAssignment->class_count }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="text-center text-muted">No class assignments yet.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal fade" id="createReviewModal" tabindex="-1" aria-labelledby="createReviewModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="createReviewModalLabel">Review Before Saving</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <p class="mb-3">Confirm these details before saving.</p>
                        <dl class="row mb-0" id="createReviewDetails"></dl>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Go Back</button>
                        <button type="button" class="btn btn-primary" id="confirmCreateButton">Confirm and Save</button>
                    </div>
                </div>
            </div>
        </div>
    </main>
    @include('partials.notifications-modal')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const reviewModalElement = document.getElementById('createReviewModal');
            const reviewDetails = document.getElementById('createReviewDetails');
            const confirmButton = document.getElementById('confirmCreateButton');
            if (!reviewModalElement || !reviewDetails || !confirmButton || !window.bootstrap?.Modal) return;

            const reviewModal = bootstrap.Modal.getOrCreateInstance(reviewModalElement);
            let pendingForm = null;

            function addReviewDetail(label, value) {
                const term = document.createElement('dt');
                term.className = 'col-sm-4';
                term.textContent = label;

                const description = document.createElement('dd');
                description.className = 'col-sm-8';
                description.textContent = value?.trim() || 'Not provided';

                reviewDetails.append(term, description);
            }

            function selectedOptionText(form, selector) {
                return form.querySelector(selector)?.selectedOptions[0]?.text.trim() || '';
            }

            document.querySelectorAll('form[data-review-type]').forEach((form) => {
                form.addEventListener('submit', (event) => {
                    if (form.dataset.reviewConfirmed === 'true') {
                        delete form.dataset.reviewConfirmed;
                        return;
                    }

                    event.preventDefault();
                    pendingForm = form;
                    reviewDetails.replaceChildren();

                    if (form.dataset.reviewType === 'program') {
                        addReviewDetail('College', selectedOptionText(form, '#college_id_display'));
                        addReviewDetail('Course Abbreviation', form.elements.program_abbr.value);
                        addReviewDetail('Course Name', form.elements.program_name.value);
                        addReviewDetail('Description', form.elements.description.value || 'None');
                    } else {
                        addReviewDetail('Program', selectedOptionText(form, '[name="program_id"]'));
                        addReviewDetail('Year', selectedOptionText(form, '[name="year_level"]'));
                        addReviewDetail('Section', selectedOptionText(form, '[name="section"]'));
                        addReviewDetail('Class Count', form.elements.class_count.value);
                    }

                    reviewModal.show();
                });
            });

            confirmButton.addEventListener('click', () => {
                if (!pendingForm) return;

                const form = pendingForm;
                pendingForm = null;
                form.dataset.reviewConfirmed = 'true';
                reviewModal.hide();
                form.requestSubmit();
            });
        });
    </script>
</body>
</html>
