<!DOCTYPE html>
<html lang="en">
<head>
    <?php echo $__env->make('partials.favicon', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <?php echo app('Illuminate\Foundation\Vite')(['resources/sass/app.scss', 'resources/js/bootstrap-vendor.js']); ?>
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
        <?php echo $__env->make('sidebar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

        <main class="app-shell__content container mt-4 mb-5 p-4">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($errors->any()): ?>
                <div class="alert alert-danger" role="alert">
                    <ul class="mb-0">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                            <li><?php echo e($error); ?></li>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    </ul>
                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('success')): ?>
                <div class="alert alert-success" role="status"><?php echo e(session('success')); ?></div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            <div class="row g-4">
                <div class="col-12 col-lg-6">
                    <div class="card shadow">
                        <div class="card-body">
                            <h5 class="card-title">Add Course</h5>
                            <form id="courseCreateForm" action="<?php echo e(route('course.store')); ?>" method="POST">
                                <?php echo csrf_field(); ?>

                                <div class="mb-3">
                                    <?php
                                        $sessionRole = (int) (session('user_role') ?? 0);
                                        $currentUser = \App\Models\User::find(session('user_id'));
                                        $currentCollegeId = (int) ($currentUser?->college_id ?? 0);
                                        $currentCollegeName = $currentCollegeId
                                            ? (\App\Models\college::query()->where('id', $currentCollegeId)->value('college_name'))
                                            : null;
                                    ?>

                                    <input type="hidden" name="college_id" value="<?php echo e($currentCollegeId); ?>">

                                    <label for="college_id" class="form-label">College</label>
                                    <select id="college_id" class="form-select" disabled>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($currentCollegeId): ?>
                                            <option value="<?php echo e($currentCollegeId); ?>" selected>
                                                <?php echo e($currentCollegeName ?? ('Assigned to your college (ID: ' . $currentCollegeId . ')')); ?>

                                            </option>
                                        <?php else: ?>
                                            <option selected>No assigned college. Please contact Admin.</option>
                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <input type="text" name="course_code" placeholder="course Code" class="form-control" required>
                                </div>

                                <div class="mb-3">
                                    <label for="course_name" class="form-label">Course Name</label>
                                    <input id="course_name" type="text" name="course_name" placeholder="Course Name" class="form-control" required>
                                </div>
                                <div class="row g-3">
                                    <div class="col-sm-6">
                                        <label for="lecture_units" class="form-label">Lecture Units</label>
                                        <input id="lecture_units" name="lecture_units" type="number" min="0" step="1" class="form-control" required>
                                    </div>
                                    <div class="col-sm-6">
                                        <label for="lab_units" class="form-label">Lab Units</label>
                                        <input id="lab_units" name="lab_units" type="number" min="0" step="1" class="form-control" required>
                                    </div>
                                    <div class="col-12">
                                        <label for="create_fte_units" class="form-label">FTE Units (Lecture + Lab)</label>
                                        <input id="create_fte_units" type="number" class="form-control" value="0" readonly>
                                    </div>
                                </div>

                                <button type="submit" class="btn btn-primary">Add Subject</button>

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
                                                    <dt class="col-sm-4">Subject Code</dt>
                                                    <dd class="col-sm-8" id="confirmCourseCode">-</dd>
                                                    <dt class="col-sm-4">Subject Name</dt>
                                                    <dd class="col-sm-8" id="confirmCourseName">-</dd>
                                                    <dt class="col-sm-4">Lecture Units</dt>
                                                    <dd class="col-sm-8" id="confirmLectureUnits">-</dd>
                                                    <dt class="col-sm-4">Lab Units</dt>
                                                    <dd class="col-sm-8" id="confirmLabUnits">-</dd>
                                                    <dt class="col-sm-4">FTE Units</dt>
                                                    <dd class="col-sm-8" id="confirmFteUnits">-</dd>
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
                                    const lectureUnits = form.querySelector('[name="lecture_units"]');
                                    const labUnits = form.querySelector('[name="lab_units"]');
                                    const fteUnits = form.querySelector('#create_fte_units');

                                    function updateFtePreview() {
                                        fteUnits.value = (Number(lectureUnits.value) || 0) + (Number(labUnits.value) || 0);
                                    }

                                    lectureUnits.addEventListener('input', updateFtePreview);
                                    labUnits.addEventListener('input', updateFtePreview);

                                    form.addEventListener('submit', function (event) {
                                        if (confirmationAccepted) {
                                            confirmationAccepted = false;
                                            return;
                                        }

                                        event.preventDefault();
                                        document.getElementById('confirmCourseCollege').textContent = form.querySelector('#college_id')?.selectedOptions[0]?.text.trim() || 'Not selected';
                                        document.getElementById('confirmCourseCode').textContent = form.querySelector('[name="course_code"]').value || 'Not provided';
                                        document.getElementById('confirmCourseName').textContent = form.querySelector('[name="course_name"]').value || 'Not provided';
                                        document.getElementById('confirmLectureUnits').textContent = lectureUnits.value;
                                        document.getElementById('confirmLabUnits').textContent = labUnits.value;
                                        document.getElementById('confirmFteUnits').textContent = fteUnits.value;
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
                            <h5 class="card-title">Subject List</h5>

                            <div class="table-responsive">
                                <table class="table table-sm align-middle">
                                    <thead>
                                        <tr>
                                            <th>Code</th>
                                            <th>Description</th>
                                            <th>Lecture Units</th>
                                            <th>Lab Units</th>
                                            <th>FTE Units</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $course; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $courseItem): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                            <tr>
                                                <td><?php echo e($courseItem->course_code); ?></td>
                                                <td><?php echo e($courseItem->course_name); ?></td>
                                                <td><?php echo e($courseItem->lecture_units ?? 'Not recorded'); ?></td>
                                                <td><?php echo e($courseItem->lab_units ?? 'Not recorded'); ?></td>
                                                <td><?php echo e($courseItem->fte_units); ?></td>
                                                <td class="text-nowrap">
                                                    <button type="button" class="btn btn-sm btn-outline-primary btn-edit fw-semibold" title="Edit" aria-label="Edit <?php echo e($courseItem->course_code); ?>" data-bs-toggle="modal" data-bs-target="#editCourseModal<?php echo e($courseItem->id); ?>">✏️</button>
                                                    <form method="POST" action="<?php echo e(route('course.archive', $courseItem->id)); ?>" class="d-inline" onsubmit="return confirm('Delete this course?')">
                                                        <?php echo csrf_field(); ?>
                                                        <?php echo method_field('DELETE'); ?>
                                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete" aria-label="Delete">🗑</button>
                                                    </form>
                                                </td>
                                            </tr>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                            <tr>
                                                <td colspan="6" class="text-center">No course yet</td>
                                            </tr>
                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $course; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $courseItem): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                <div class="modal fade" id="editCourseModal<?php echo e($courseItem->id); ?>" tabindex="-1" aria-labelledby="editCourseModalLabel<?php echo e($courseItem->id); ?>" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="editCourseModalLabel<?php echo e($courseItem->id); ?>">Edit Subject</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <form method="POST" action="<?php echo e(route('course.update', $courseItem->id)); ?>" class="course-edit-form">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('PUT'); ?>
                                <input type="hidden" name="college_id" value="<?php echo e($courseItem->college_id); ?>">

                                <div class="modal-body">
                                    <div class="mb-3">
                                        <label class="form-label" for="editCourseCode<?php echo e($courseItem->id); ?>">Subject Code</label>
                                        <input type="text" class="form-control" id="editCourseCode<?php echo e($courseItem->id); ?>" name="course_code" value="<?php echo e($courseItem->course_code); ?>" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label" for="editCourseName<?php echo e($courseItem->id); ?>">Description</label>
                                        <input type="text" class="form-control" id="editCourseName<?php echo e($courseItem->id); ?>" name="course_name" value="<?php echo e($courseItem->course_name); ?>" required>
                                    </div>
                                    <div class="row g-3 mb-3">
                                        <div class="col-sm-6">
                                            <label class="form-label" for="editLectureUnits<?php echo e($courseItem->id); ?>">Lecture Units</label>
                                            <input type="number" min="0" step="1" class="form-control" id="editLectureUnits<?php echo e($courseItem->id); ?>" name="lecture_units" value="<?php echo e($courseItem->lecture_units); ?>">
                                        </div>
                                        <div class="col-sm-6">
                                            <label class="form-label" for="editLabUnits<?php echo e($courseItem->id); ?>">Lab Units</label>
                                            <input type="number" min="0" step="1" class="form-control" id="editLabUnits<?php echo e($courseItem->id); ?>" name="lab_units" value="<?php echo e($courseItem->lab_units); ?>">
                                        </div>
                                        <div class="col-12">
                                            <label class="form-label" for="editFteUnits<?php echo e($courseItem->id); ?>">FTE Units (Lecture + Lab)</label>
                                            <input type="number" class="form-control" id="editFteUnits<?php echo e($courseItem->id); ?>" value="<?php echo e($courseItem->fte_units); ?>" data-legacy-fte="<?php echo e($courseItem->fte_units); ?>" readonly>
                                        </div>
                                    </div>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($courseItem->lecture_units === null && $courseItem->lab_units === null): ?>
                                        <p class="form-text">This course has an existing total FTE but no unit breakdown. Leave both unit fields blank to preserve its FTE, or enter both to save a breakdown.</p>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    <div class="mb-0">
                                        <label class="form-label" for="editCourseDescription<?php echo e($courseItem->id); ?>">Description</label>
                                        <textarea class="form-control" id="editCourseDescription<?php echo e($courseItem->id); ?>" name="description" rows="3"><?php echo e($courseItem->description); ?></textarea>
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
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            <script>
                document.querySelectorAll('.course-edit-form').forEach(function (form) {
                    const lectureUnits = form.querySelector('[name="lecture_units"]');
                    const labUnits = form.querySelector('[name="lab_units"]');
                    const fteUnits = form.querySelector('[id^="editFteUnits"]');

                    function updateFtePreview() {
                        if (lectureUnits.value === '' && labUnits.value === '') {
                            fteUnits.value = fteUnits.dataset.legacyFte;
                            return;
                        }

                        fteUnits.value = (Number(lectureUnits.value) || 0) + (Number(labUnits.value) || 0);
                    }

                    lectureUnits.addEventListener('input', updateFtePreview);
                    labUnits.addEventListener('input', updateFtePreview);
                });
            </script>
        </main>
        <?php echo $__env->make('partials.notifications-modal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    </div>
</body>
</html>
<?php /**PATH D:\4th year\capstone project\RFInsiDe\resources\views/course.blade.php ENDPATH**/ ?>