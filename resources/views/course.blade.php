<!DOCTYPE html>
<html lang="en">
<head>
    @include('partials.favicon')
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

        @vite(['resources/sass/app.scss', 'resources/js/bootstrap-vendor.js'])
<title>RFInsiDe - Courses</title>
</head>
<body>
    <style>
        /* Ensure content doesn’t overlap the fixed sidebar (matches dashboard-admin/course patterns) */
        .app-shell { display: flex; min-height: 100vh; }
        .app-shell__content { flex: 1; min-width: 0; margin-left: 260px; }
        @media (max-width: 767.98px) {
            .app-shell__content { margin-left: 0; }
        }
    </style>

    <div class="app-shell">
        @include('sidebar')

        <main class="app-shell__content container mt-4 mb-5 p-4">
            <div class="row g-4">
                <div class="col-12 col-lg-6">
                    <div class="card shadow">
                        <div class="card-body">
                            <h5 class="card-title">Add Course</h5>
                            <form id="courseCreateForm" action="{{ route('course.store') }}" method="POST">
                                @csrf

                                <div class="mb-3">
                                    @php
                                        $sessionRole = (int) (session('user_role') ?? 0);
                                        $currentUser = \App\Models\User::find(session('user_id'));
                                        $currentCollegeId = (int) ($currentUser?->college_id ?? 0);
                                        $currentCollegeName = $currentCollegeId
                                            ? (\App\Models\college::query()->where('id', $currentCollegeId)->value('college_name'))
                                            : null;
                                    @endphp

                                    <input type="hidden" name="college_id" value="{{ $currentCollegeId }}">

                                    <label for="college_id" class="form-label">College</label>
                                    <select id="college_id" class="form-select" disabled>
                                        @if($currentCollegeId)
                                            <option value="{{ $currentCollegeId }}" selected>
                                                {{ $currentCollegeName ?? ('Assigned to your college (ID: ' . $currentCollegeId . ')') }}
                                            </option>
                                        @else
                                            <option selected>No assigned college. Please contact Admin.</option>
                                        @endif
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <input type="text" name="course_code" placeholder="course Code" class="form-control" required>
                                </div>

                                <div class="mb-3">
                                    <label for="course_name" class="form-label">Course Name</label>
                                    <input id="course_name" type="text" name="course_name" placeholder="Course Name" class="form-control" required>
                                </div>
                                <div class="mb-3">
                                    <label for="units" class="form-label">units</label>
                                    <input id="units" name="units" type="number" min="1" max="10" class="form-control" required>
                                </div>

                                <button type="submit" class="btn btn-primary">Add Course</button>

                                <div class="modal fade" id="courseConfirmationModal" tabindex="-1" aria-labelledby="courseConfirmationModalLabel" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="courseConfirmationModalLabel">Confirm Course</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                <p class="mb-3">Please double-check the course details before saving.</p>
                                                <dl class="row mb-0">
                                                    <dt class="col-sm-4">College</dt>
                                                    <dd class="col-sm-8" id="confirmCourseCollege">-</dd>
                                                    <dt class="col-sm-4">Course Code</dt>
                                                    <dd class="col-sm-8" id="confirmCourseCode">-</dd>
                                                    <dt class="col-sm-4">Course Name</dt>
                                                    <dd class="col-sm-8" id="confirmCourseName">-</dd>
                                                    <dt class="col-sm-4">units</dt>
                                                    <dd class="col-sm-8" id="confirmCourseUnit">-</dd>
                                                </dl>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Go Back</button>
                                                <button type="button" class="btn btn-primary" id="confirmCourseButton">Confirm and Save</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>
                            <script>
                                document.addEventListener('DOMContentLoaded', function () {
                                    const form = document.getElementById('courseCreateForm');
                                    const modalElement = document.getElementById('courseConfirmationModal');
                                    if (!form || !modalElement) return;

                                    const confirmationModal = new bootstrap.Modal(modalElement);
                                    const confirmButton = document.getElementById('confirmCourseButton');
                                    let confirmationAccepted = false;

                                    form.addEventListener('submit', function (event) {
                                        if (confirmationAccepted) {
                                            confirmationAccepted = false;
                                            return;
                                        }

                                        event.preventDefault();
                                        document.getElementById('confirmCourseCollege').textContent = form.querySelector('#college_id')?.selectedOptions[0]?.text.trim() || 'Not selected';
                                        document.getElementById('confirmCourseCode').textContent = form.querySelector('[name="course_code"]').value || 'Not provided';
                                        document.getElementById('confirmCourseName').textContent = form.querySelector('[name="course_name"]').value || 'Not provided';
                                        document.getElementById('confirmCourseUnit').textContent = form.querySelector('[name="units"]').value || 'Not provided';
                                        confirmationModal.show();
                                    });

                                    confirmButton.addEventListener('click', function () {
                                        confirmationAccepted = true;
                                        confirmationModal.hide();
                                        form.requestSubmit();
                                    });
                                });
                            </script>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-lg-6">
                    <div class="card shadow">
                        <div class="card-body">
                            <h5 class="card-title">Course List</h5>

                            <div class="table-responsive">
                                <table class="table table-sm align-middle">
                                    <thead>
                                        <tr>
                                            <th>Course</th>
                                            <th>Code</th>
                                            <th>Name</th>
                                            <th>units</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        {{-- course --}}
                                        @forelse($course as $courseItem)
                                            <tr>
                                                <td>{{ $courseItem->course_name ?? 'N/A' }}</td>
                                                <td>{{ $courseItem->course_code }}</td>
                                                <td>{{ $courseItem->course_name }}</td>
                                                <td>{{ Str::limit($courseItem->units, 30) }}</td>
                                                <td class="text-nowrap">
                                                    <button type="button" class="btn btn-sm btn-outline-primary btn-edit fw-semibold" title="Edit" aria-label="Edit {{ $courseItem->course_code }}" data-bs-toggle="modal" data-bs-target="#editCourseModal{{ $courseItem->id }}">✏️</button>
                                                    <form method="POST" action="{{ route('course.archive', $courseItem->id) }}" class="d-inline" onsubmit="return confirm('Delete this course?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete" aria-label="Delete">🗑</button>
                                                    </form>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="5" class="text-center">No course yet</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            @foreach($course as $courseItem)
                <div class="modal fade" id="editCourseModal{{ $courseItem->id }}" tabindex="-1" aria-labelledby="editCourseModalLabel{{ $courseItem->id }}" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="editCourseModalLabel{{ $courseItem->id }}">Edit Subject</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <form method="POST" action="{{ route('course.update', $courseItem->id) }}">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="college_id" value="{{ $courseItem->college_id }}">

                                <div class="modal-body">
                                    <div class="mb-3">
                                        <label class="form-label" for="editCourseCode{{ $courseItem->id }}">Course Code</label>
                                        <input type="text" class="form-control" id="editCourseCode{{ $courseItem->id }}" name="course_code" value="{{ $courseItem->course_code }}" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label" for="editCourseName{{ $courseItem->id }}">Course Name</label>
                                        <input type="text" class="form-control" id="editCourseName{{ $courseItem->id }}" name="course_name" value="{{ $courseItem->course_name }}" required>
                                    </div>
                                    <div class="mb-0">
                                        <label class="form-label" for="editCourseDescription{{ $courseItem->id }}">Description</label>
                                        <textarea class="form-control" id="editCourseDescription{{ $courseItem->id }}" name="description" rows="3">{{ $courseItem->description }}</textarea>
                                    </div>
                                </div>

                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                    <button type="submit" class="btn btn-primary">Update Subject</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </main>
        @include('partials.notifications-modal')
    </div>
</body>
</html>
