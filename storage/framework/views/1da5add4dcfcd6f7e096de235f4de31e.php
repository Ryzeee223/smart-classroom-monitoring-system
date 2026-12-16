                                                            <td>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php echo $__env->make('partials.favicon', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
   
     <?php echo app('Illuminate\Foundation\Vite')(['resources/sass/app.scss', 'resources/js/bootstrap-vendor.js']); ?>

    <title>RFInsiDe - My Schedule</title>
</head>
<body>
    <style>
        .app-shell{display:flex; min-height:100vh;}
        .app-shell__content{flex:1; min-width:0; margin-left:260px;}
        @media (max-width: 767.98px){
            .app-shell__content{margin-left:0;}
        }

        body{
            overflow-x:auto;
            overflow-y:auto;
        }

        .my-schedule-card {
            overflow: hidden;
            border: 1px solid rgba(46,111,181,0.12);
        }

        .my-schedule-card > .card-header {
            padding: 1.15rem 1.35rem;
            background: linear-gradient(135deg, rgba(47,143,98,0.13), rgba(46,111,181,0.12));
            border-bottom: 1px solid rgba(46,111,181,0.12);
        }

        .schedule-period {
            padding-top: 1rem;
            border-top: 1px solid rgba(46,111,181,0.12);
        }

        .schedule-period__header {
            padding: .7rem .85rem;
            margin-bottom: .75rem;
            background: linear-gradient(90deg, rgba(47,143,98,0.08), rgba(46,111,181,0.06));
            border-left: 4px solid #2f8f62;
            border-radius: .5rem;
        }

        .schedule-period__title {
            margin: 0;
            color: #1f6d4a;
            font-size: .8rem;
            letter-spacing: .06em;
        }

        .schedule-count {
            padding: .25rem .65rem;
            border: 1px solid rgba(46,111,181,0.16);
            border-radius: 999px;
            background: rgba(46,111,181,0.08);
            color: #245c98;
            font-size: .8rem;
            font-weight: 700;
            white-space: nowrap;
        }

        .schedule-table thead th {
            padding-top: .8rem;
            padding-bottom: .8rem;
            background: linear-gradient(135deg, #2f8f62, #2e6fb5);
            border-color: rgba(255,255,255,0.16);
            color: #fff;
            white-space: nowrap;
        }

        .schedule-table tbody tr {
            transition: background-color .18s ease;
        }

        .my-schedule-card .schedule-faculty-toggle {
            width: 100%;
            min-height: 2.75rem;
            padding: .6rem .85rem;
            border: 1px solid rgba(47,143,98,0.2);
            border-radius: .5rem;
            background: rgba(47,143,98,0.07);
            color: #1f6d4a;
            font-weight: 700;
            text-decoration: none;
        }

        .my-schedule-card .schedule-faculty-toggle::after {
            content: "";
            width: .55rem;
            height: .55rem;
            margin-left: .75rem;
            border-right: 2px solid currentColor;
            border-bottom: 2px solid currentColor;
            transform: rotate(45deg) translateY(-2px);
            transition: transform .18s ease;
        }

        .my-schedule-card .schedule-faculty-toggle[aria-expanded="true"]::after {
            transform: rotate(225deg) translate(-2px, -1px);
        }

        .my-schedule-card .schedule-dropdown {
            padding: .75rem;
            border: 1px solid rgba(46,111,181,0.18);
            border-radius: .65rem;
            background: rgba(235,245,250,0.48);
        }

        body[data-theme="dark"] .my-schedule-card {
            border-color: rgba(148,163,184,0.22);
        }

        body[data-theme="dark"] .my-schedule-card > .card-header {
            background: linear-gradient(135deg, rgba(47,143,98,0.24), rgba(46,111,181,0.24));
            border-bottom-color: rgba(148,163,184,0.2);
            color: #f1f5f9;
        }

        body[data-theme="dark"] .schedule-period {
            border-top-color: rgba(148,163,184,0.2);
        }

        body[data-theme="dark"] .schedule-period__header {
            background: linear-gradient(90deg, rgba(47,143,98,0.16), rgba(46,111,181,0.16));
            border-left-color: #f3d65d;
        }

        body[data-theme="dark"] .schedule-period__title {
            color: #b7f0ce;
        }

        body[data-theme="dark"] .schedule-count {
            background: rgba(46,111,181,0.2);
            border-color: rgba(125,211,252,0.24);
            color: #d7efff;
        }

    </style>

    <div class="app-shell">
        <div class="d-none d-md-block">
            <?php echo $__env->make('sidebar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </div>
      

        
            <div class="app-shell__content">
            <div class="container mt-5">


                <div class="row justify-content-center">
                    <div class="col-12 col-xxl-10">
                        <div class="card my-schedule-card shadow-lg">
                            <div class="card-header">
                                <h5 class="mb-0">Welcome, <?php echo e($current_user->first_name); ?> <?php echo e($current_user->last_name); ?>!</h5>
                                <p class="mb-0">Here's your schedule for the semester.</p>
                            </div>

                            <div class="card-body">
                                <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
                                    <h4 class="mb-0">My Schedule and Attendance</h4>
                                    <span class="text-muted"><?php echo e($displayScheduleCount); ?> schedule(s)</span>
                                </div>

                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $groupedSchedules; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $groupKey => $groupItems): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                    <div class="schedule-period mb-4">
                                        <div class="schedule-period__header d-flex align-items-center justify-content-between gap-2">
                                            <h6 class="schedule-period__title text-uppercase fw-bold"><?php echo e($groupKey); ?></h6>
                                            <span class="schedule-count"><?php echo e($groupItems->count()); ?> item(s)</span>
                                        </div>

                                        <div class="table-responsive" style="min-height: 180px;">
                                            <table class="table table-striped table-hover align-middle schedule-table">
                                                <thead>
                                                    <tr>
                                                        <th>Program</th>
                                                        <th>Course</th>
                                                        <th>Day</th>
                                                        <th>Time</th>
                                                        <th>Room</th>
                                                        <th>Status</th>
                                                       
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $groupItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $schedule): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                                        <tr>
                                                            <td><?php echo e($schedule->Program?->program_abbr ?? $schedule->programs?->program_abbr ?? $schedule->programs?->program_name ?? 'N/A'); ?> <?php echo e($schedule->year_level); ?> <?php echo e($schedule->section); ?></td>
                                                            <td><?php echo e($schedule->course?->course_code ?? 'N/A'); ?></td>
                                                            <td>
                                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($schedule->type === 'temporary' && $schedule->temporary_date): ?>
                                                                    <?php echo e(\Illuminate\Support\Carbon::parse($schedule->temporary_date)->format('D, M j, Y')); ?>

                                                                <?php else: ?>
                                                                    <?php echo e($schedule->compact_day ?? ($schedule->day ?? ($schedule->Day ?? 'N/A'))); ?>

                                                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                            </td>
                                                            <td>
                                                                <?php
                                                                    $startTime = $schedule->start_time ?? ($schedule->Start_time ?? null);
                                                                    $endTime = $schedule->end_time ?? ($schedule->End_time ?? null);
                                                                ?>
                                                                <?php echo e($startTime ? \Illuminate\Support\Carbon::parse($startTime)->format('g:i A') : 'N/A'); ?>

                                                                -
                                                                <?php echo e($endTime ? \Illuminate\Support\Carbon::parse($endTime)->format('g:i A') : 'N/A'); ?>

                                                            </td>
                                                            <td><?php echo e($schedule->room?->room_name ?? 'N/A'); ?></td>
                                                            <td>
                                                                <span class="badge <?php echo e($schedule->type === 'temporary' && $schedule->status !== 'approved' ? 'bg-warning text-dark' : 'bg-success'); ?>">
                                                                    <?php echo e($schedule->type === 'temporary' ? ucfirst($schedule->status ?? 'waiting') : ucfirst($schedule->sched_Status ?? 'Regular')); ?>

                                                                </span>
                                                            </td>
                                                        </tr>
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>

                                                    <?php $temporaryScheduleId = 'temporarySchedule_' . $loop->index; ?>
                                                    <?php
                                                        $temporaryScheduleModalId = $temporaryScheduleId . '_modal';
                                                        $temporaryScheduleFormId = $temporaryScheduleId . '_form';
                                                        $startTimeOptions = [];
                                                        $endTimeOptions = [];
                                                        $timeCursor = \Illuminate\Support\Carbon::createFromTimeString('07:00:00');
                                                        $timeLimit = \Illuminate\Support\Carbon::createFromTimeString('17:00:00');

                                                        while ($timeCursor <= $timeLimit) {
                                                            $startTimeOptions[] = [
                                                                'value' => $timeCursor->format('H:i:s'),
                                                                'label' => $timeCursor->format('g:i A'),
                                                            ];
                                                            $endTime = $timeCursor->copy()->addHour();
                                                            $endTimeOptions[] = [
                                                                'value' => $endTime->format('H:i:s'),
                                                                'label' => $endTime->format('g:i A'),
                                                            ];
                                                            $timeCursor->addMinutes(30);
                                                        }

                                                        $temporaryScheduleFields = [
                                                            [
                                                                'label' => 'Program',
                                                                'name' => 'program_id',
                                                                'options' => $programs->map(fn ($program) => [
                                                                    'value' => $program->id,
                                                                    'label' => $program->program_abbr ?: $program->program_name,
                                                                ]),
                                                            ],
                                                            [
                                                                'label' => 'Year Level',
                                                                'name' => 'year_level',
                                                                'options' => [
                                                                    ['value' => '1', 'label' => '1st'],
                                                                    ['value' => '2', 'label' => '2nd'],
                                                                    ['value' => '3', 'label' => '3rd'],
                                                                    ['value' => '4', 'label' => '4th'],
                                                                ],
                                                            ],
                                                            [
                                                                'label' => 'Section',
                                                                'name' => 'section',
                                                                'options' => collect(range('A', 'J'))->map(fn ($section) => [
                                                                    'value' => $section,
                                                                    'label' => $section,
                                                                ]),
                                                            ],
                                                            [
                                                                'label' => 'Course',
                                                                'name' => 'Course',
                                                                'options' => $courses->map(fn ($course) => [
                                                                    'value' => $course->id,
                                                                    'label' => '(' . $course->course_code . ') ' . $course->course_name,
                                                                ]),
                                                            ],
                                                            [
                                                                'label' => 'Day',
                                                                'name' => 'Day',
                                                                'options' => collect(['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'])->map(fn ($day) => [
                                                                    'value' => $day,
                                                                    'label' => $day,
                                                                ]),
                                                            ],
                                                            ['label' => 'Start Time', 'name' => 'Start_time', 'options' => $startTimeOptions],
                                                            ['label' => 'End Time', 'name' => 'End_time', 'options' => $endTimeOptions],
                                                            [
                                                                'label' => 'Room',
                                                                'name' => 'Room',
                                                                'options' => $rooms->map(fn ($room) => [
                                                                    'value' => $room->id,
                                                                    'label' => $room->room_name,
                                                                ]),
                                                            ],
                                                        ];
                                                    ?>
                                                    <tr>
                                                        <td colspan="6">
                                                            <div class="d-flex justify-content-end">
                                                                <button class="btn btn-primary" type="button" data-bs-toggle="modal" data-bs-target="#<?php echo e($temporaryScheduleModalId); ?>">
                                                                    Add Temporary Schedule
                                                                </button>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                            <div class="modal fade" id="<?php echo e($temporaryScheduleModalId); ?>" tabindex="-1" aria-labelledby="<?php echo e($temporaryScheduleModalId); ?>_title" aria-hidden="true">
                                                <div class="modal-dialog modal-lg modal-dialog-scrollable">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title" id="<?php echo e($temporaryScheduleModalId); ?>_title">Add Temporary Schedule</h5>
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                        </div>
                                                        <form method="POST" action="<?php echo e(route('myschedule.temporary.store')); ?>" id="<?php echo e($temporaryScheduleFormId); ?>" class="temporary-schedule-form">
                                                            <?php echo csrf_field(); ?>
                                                            <div class="modal-body">
                                                                <div class="temporary-schedule-fields row g-3">
                                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $temporaryScheduleFields; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $field): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                                                        <div class="col-12 col-md-6">
                                                                            <label class="form-label mb-1" for="<?php echo e($temporaryScheduleId); ?>_<?php echo e($field['name']); ?>"><?php echo e($field['label']); ?></label>
                                                                            <select class="form-select" id="<?php echo e($temporaryScheduleId); ?>_<?php echo e($field['name']); ?>" name="<?php echo e($field['name']); ?>" data-confirm-label="<?php echo e($field['label']); ?>" required>
                                                                                <option value="">Select <?php echo e($field['label']); ?></option>
                                                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $field['options']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $option): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                                                                    <option value="<?php echo e($option['value']); ?>"><?php echo e($option['label']); ?></option>
                                                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                                            </select>
                                                                        </div>
                                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                                    <div class="col-12 col-md-6">
                                                                        <label class="form-label mb-1" for="<?php echo e($temporaryScheduleId); ?>_set_date">Set Date</label>
                                                                        <input type="date" class="form-control" id="<?php echo e($temporaryScheduleId); ?>_set_date" name="date" data-confirm-label="Set Date" min="<?php echo e(now()->toDateString()); ?>" required>
                                                                    </div>
                                                                </div>
                                                                <input type="hidden" name="Semester" value="<?php echo e($activeTerm?->semester ?? ''); ?>">
                                                                <input type="hidden" name="School_year" value="<?php echo e($activeTerm?->school_year ?? ''); ?>">
                                                                <div class="temporary-schedule-confirmation d-none mt-3">
                                                                    <p class="mb-2">Review the details before adding this one-time schedule.</p>
                                                                    <dl class="row mb-0" data-confirmation-summary></dl>
                                                                </div>
                                                            </div>
                                                            <div class="modal-footer">
                                                                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                                                                <button type="button" class="btn btn-outline-secondary d-none" data-confirmation-back>Back</button>
                                                                <button type="submit" class="btn btn-primary" data-confirmation-review>Review Details</button>
                                                                <button type="button" class="btn btn-success d-none" data-confirmation-submit>Confirm and Add</button>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                    </div>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                    <div class="text-center py-5">
                                        <h5 class="mb-2">No schedules found.</h5>
                                        <p class="text-muted mb-0">Once your faculty schedules are assigned, they will appear here.</p>
                                    </div>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                                <section class="schedule-period mt-4" aria-labelledby="myAttendanceHeading">
                                    <div class="schedule-period__header d-flex align-items-center justify-content-between gap-2">
                                        <h6 class="schedule-period__title text-uppercase fw-bold" id="myAttendanceHeading">My Attendance</h6>
                                        <span class="schedule-count"><?php echo e($myAttendance->count()); ?> record(s)</span>
                                    </div>

                                    <div class="table-responsive">
                                        <table class="table table-hover align-middle schedule-table mb-0">
                                            <thead>
                                                <tr>
                                                    <th>Class</th>
                                                    <th>Faculty Name</th>
                                                    <th>Room</th>
                                                    <th>Time In</th>
                                                    <th>Time Out</th>
                                                    <th>Course</th>
                                                    <th>Status</th>
                                                </tr>
                                            </thead>
                                            <tbody id="my-attendance-body">
                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $myAttendance; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $attendance): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                                    <?php $attendanceSchedule = $attendance->schedule; ?>
                                                    <tr>
                                                        <td><?php echo e($attendanceSchedule?->course?->course_code ?? 'N/A'); ?></td>
                                                        <td><?php echo e(trim(($attendanceSchedule?->user?->first_name ?? '') . ' ' . ($attendanceSchedule?->user?->last_name ?? '')) ?: 'N/A'); ?></td>
                                                        <td><?php echo e($attendanceSchedule?->room?->room_name ?? 'N/A'); ?></td>
                                                        <td><?php echo e($attendance->time_in ? \Illuminate\Support\Carbon::parse($attendance->time_in)->format('g:i A') : '-'); ?></td>
                                                        <td><?php echo e($attendance->time_out ? \Illuminate\Support\Carbon::parse($attendance->time_out)->format('g:i A') : '-'); ?></td>
                                                        <td><?php echo e($attendanceSchedule?->course?->course_name ?? 'N/A'); ?></td>
                                                        <td>
                                                            <?php
                                                                $statusClass = in_array($attendance->status, ['attended', 'present'], true)
                                                                    ? 'bg-success'
                                                                    : (in_array($attendance->status, ['absent', 'overtime'], true)
                                                                        ? 'bg-danger'
                                                                        : ($attendance->status === 'ongoing' ? 'bg-primary' : 'bg-warning text-dark'));
                                                            ?>
                                                            <span class="badge <?php echo e($statusClass); ?>"><?php echo e(ucwords(str_replace('_', ' ', $attendance->status ?? 'waiting'))); ?></span>
                                                        </td>

                                                    </tr>
                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                    <tr>
                                                        <td colspan="7" class="text-center py-4 text-muted">No attendance records found for today.</td>
                                                    </tr>
                                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                               
                                            </tbody>
                                        </table>
                                    </div>
                                </section>
                            </div>
                        </div>
                    </div>
                </div>

                
            <div class="row justify-content-center mt-5">
                <div class="col-12 col-xxl-10">
                    <div class="card justify-content-center shadow-lg">
                        <div class="card-header justify-content-center align-items-center d-flex flex-column gap-2">
                            <h4 class="mb-0">Individual Faculty Load (IFL)</h4>
                            <div class="text-muted">
                                <?php echo e($activeTerm?->semester ?? 'No active semester'); ?>

                                &middot;
                                <?php echo e($activeTerm?->school_year ?? 'No active school year'); ?>

                            </div>
                        </div>
                        <div class="card-body d-flex flex-column gap-3">
                            <div class="row g-3">
                                <div class="col-12 col-sm-6 col-lg">
                                    <div class="small text-muted">Academic Rank</div>
                                    <div class="fw-semibold"><?php echo e($current_user->Academic_rank ?: 'N/A'); ?></div>
                                </div>
                                <div class="col-12 col-sm-6 col-lg">
                                    <div class="small text-muted">Educational Attainment</div>
                                    <div class="fw-semibold"><?php echo e($current_user->educational_attainment ?: 'N/A'); ?></div>
                                </div>
                                <div class="col-12 col-sm-6 col-lg">
                                    <div class="small text-muted">Scholarship</div>
                                    <div class="fw-semibold"><?php echo e($current_user->scholarship ?: 'N/A'); ?></div>
                                </div>
                                <div class="col-12 col-sm-6 col-lg">
                                    <div class="small text-muted">Tutorial Class</div>
                                    <div class="fw-semibold"><?php echo e($current_user->tutorial_class ?: 'N/A'); ?></div>
                                </div>
                                <div class="col-12 col-sm-6 col-lg">
                                    <div class="small text-muted">Designation</div>
                                    <div class="fw-semibold"><?php echo e($current_user->designation ?: 'N/A'); ?></div>
                                </div>
                            </div>
                            <div class="row g-3">
                                <div class="col-12 col-sm-6 col-lg">
                                    <div class="small text-muted">Advisory Student Organization</div>
                                    <div class="fw-semibold"><?php echo e($current_user->advisory_student_organization ?: 'N/A'); ?></div>
                                </div>
                                <div class="col-12 col-sm-6 col-lg">
                                    <div class="small text-muted">Employment Status</div>
                                    <div class="fw-semibold"><?php echo e($current_user->employment_status ?: 'N/A'); ?></div>
                                </div>
                                <div class="col-12 col-sm-6 col-lg">
                                    <div class="small text-muted">Advisory Classes and Students</div>
                                    <div class="fw-semibold">
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $advisoryClassDetails; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $advisoryClass): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                            <div><?php echo e($advisoryClass['code']); ?> - <?php echo e($advisoryClass['class_count'] ?? 'N/A'); ?></div>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                            Not assigned
                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    </div>
                                </div>
                                <div class="col-12 col-sm-6 col-lg">
                                    <div class="small text-muted">Total Load</div>
                                    <div class="fw-semibold"><?php echo e(number_format($iflTotalUnits, 2)); ?> units</div>
                                    
                                </div>
                                <div class="col-12 col-sm-6 col-lg">
                                    <div class="small text-muted">Overload</div>
                                    <div class="fw-semibold"><?php echo e(number_format($iflOverloadUnits, 2)); ?> units</div>
                                </div>
                            </div>

                            <div class="table-responsive">
                                <table class="table table-striped table-hover align-middle mb-0">

                                    <hr>
                                    <span style="font-weight: bold; ">A. Instructional Activities</span>
                                    <thead>
                                        <tr>
                                            <th rowspan="2">Level</th>
                                            <th rowspan="2">Subject Code</th>
                                            <th rowspan="2">Descriptive Title</th>
                                            <th colspan="2" class="text-center">Units</th>
                                            <th colspan="2" class="text-center">FTE Units</th>
                                            <th colspan="3" class="text-center">Schedule</th>
                                            <th rowspan="2">Course/Year</th>
                                            <th rowspan="2">No. of Students</th>
                                        </tr>
                                        <tr>
                                            <th>Lec </th>
                                            <th>Lab </th>
                                            <th>Lec </th>
                                            <th>Lab </th>
                                            <th>Time</th>
                                            <th>Day</th>
                                            <th>Room</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $iflAssignments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $assignment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $assignment['meetings']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $meeting): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                                <tr>
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($loop->first): ?>
                                                        <td rowspan="<?php echo e($assignment['meetings']->count()); ?>">Undergraduate Studies</td>
                                                        <td rowspan="<?php echo e($assignment['meetings']->count()); ?>">
                                                            <?php echo e($assignment['course']?->course_code ?? 'Course unavailable'); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($assignment['is_overload']): ?><span class="fw-bold" aria-label="Overload subject">*</span><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                        </td>
                                                        <td rowspan="<?php echo e($assignment['meetings']->count()); ?>"><?php echo e($assignment['course']?->course_name ?? 'N/A'); ?></td>
                                                        <td rowspan="<?php echo e($assignment['meetings']->count()); ?>"><?php echo e($assignment['course']?->lecture_units ?? 'N/A'); ?></td>
                                                        <td rowspan="<?php echo e($assignment['meetings']->count()); ?>"><?php echo e($assignment['course']?->lab_units ?? 'N/A'); ?></td>
                                                        <td rowspan="<?php echo e($assignment['meetings']->count()); ?>"><?php echo e(number_format($assignment['lecture_fte'], 2)); ?></td>
                                                        <td rowspan="<?php echo e($assignment['meetings']->count()); ?>"><?php echo e(number_format($assignment['lab_fte'], 2)); ?></td>
                                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                    <td><?php echo e($meeting['time']); ?></td>
                                                    <td><?php echo e($meeting['day']); ?></td>
                                                    <td><?php echo e($meeting['room']); ?></td>
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($loop->first): ?>
                                                        <td rowspan="<?php echo e($assignment['meetings']->count()); ?>">
                                                            <?php echo e($assignment['program']?->program_abbr ?? 'Not assigned'); ?> -
                                                            Year <?php echo e($assignment['year_level']); ?>, Section <?php echo e($assignment['section']); ?>

                                                        </td>
                                                        <td rowspan="<?php echo e($assignment['meetings']->count()); ?>"><?php echo e($assignment['class_count'] ?? 'N/A'); ?></td>
                                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                </tr>
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                            <tr>
                                                <td colspan="12" class="text-center text-muted py-4">
                                                    No teaching assignments found for the active semester.
                                                </td>
                                            </tr>
                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    </tbody>
                                </table>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($iflAssignments->contains(fn ($assignment) => $assignment['is_overload'])): ?>
                                    <p class="small text-muted mt-2 mb-0">* Subject that takes cumulative FTE above 18 units in schedule order.</p>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                <hr>

                                <div>
                                    <span style="font-weight:bold;">B. Research Engagement</span>
                                </div>
                                <div class="table-responsive mt-2">
                                    <table class="table table-bordered table-sm mb-0" aria-label="Research engagement entries">
                                        <thead>
                                            <tr>
                                                <th scope="col">Capacity</th>
                                                <th scope="col">Research Title</th>
                                                <th scope="col">
                                                    Status
                                                    <div class="small fw-normal text-muted">
                                                        On-going / Finished / Presented / Published / Disseminated
                                                    </div>
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                                $researchEngagementsBySlot = ($current_user?->researchEngagements ?? collect())->keyBy('slot');
                                            ?>
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php for($researchSlot = 1; $researchSlot <= 3; $researchSlot++): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                                <?php $researchEngagement = $researchEngagementsBySlot->get($researchSlot); ?>
                                                <tr>
                                                    <td><?php echo e($researchEngagement?->capacity); ?></td>
                                                    <td><?php echo e($researchEngagement?->research_title); ?></td>
                                                    <td><?php echo e($researchEngagement?->status ? ucfirst($researchEngagement->status) : ''); ?></td>
                                                </tr>
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endfor; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                        </tbody>
                                    </table>
                                </div>
                                <hr>

                                <div>
                                    <span style="font-weight:bold;">C. Extension Engagement</span>
                                </div>
                                 <table class="table table-bordered table-sm mb-0" aria-label="Extension engagement entries">
                                        <thead>
                                            <tr>
                                                <th scope="col">Capacity</th>
                                                <th scope="col">Extension Activity</th>
                                                <th scope="col">
                                                    Status
                                                    <div class="small fw-normal text-muted">
                                                    
                                                    </div>
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                                $extensionEngagementsBySlot = ($current_user?->extensionEngagements ?? collect())->keyBy('slot');
                                            ?>
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php for($extensionSlot = 1; $extensionSlot <= 3; $extensionSlot++): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                                <?php $extensionEngagement = $extensionEngagementsBySlot->get($extensionSlot); ?>
                                                <tr>
                                                    <td><?php echo e($extensionEngagement?->capacity); ?></td>
                                                    <td><?php echo e($extensionEngagement?->activity); ?></td>
                                                    <td><?php echo e($extensionEngagement?->status ? ucfirst($extensionEngagement->status) : ''); ?></td>
                                                </tr>
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endfor; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                        </tbody>
                                    </table>
                                <div> <hr>
                                    <span style="font-weight:bold;">D. Productivity Activity</span>
                                </div>
                                     <table class="table table-bordered table-sm mb-0" aria-label="Research engagement entries">
                                        <thead>
                                            <tr>
                                                <th scope="col">Capacity</th>
                                                <th scope="col">Name of Production Actiity</th>
                                                <th scope="col">
                                                    Status
                                                    
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td class="py-3">&nbsp;</td>
                                                <td class="py-3">&nbsp;</td>
                                                <td class="py-3">&nbsp;</td>
                                            </tr>
                                            <tr>
                                                <td class="py-3">&nbsp;</td>
                                                <td class="py-3">&nbsp;</td>
                                                <td class="py-3">&nbsp;</td>
                                            </tr>
                                            <tr>
                                                <td class="py-3">&nbsp;</td>
                                                <td class="py-3">&nbsp;</td>
                                                <td class="py-3">&nbsp;</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                <div>
                                    
                                    <span style="font-weight:bold;">E. Official Time:</span> <span id="official-time"></span>
                                </div>

                                <div>
                                    <span style="font-weight:bold;">F. Continuation Time:</span> <span id="Continuation-time"></span>
                                </div>

                            </div>
                            <div class="d-flex justify-content-end">
                                <button class="btn btn-primary form-control">Generate</button>
                            </div>
                        </div>
                    </div>


                </div>
            </div>
            </div>
        </div>
    </div>
    <?php echo $__env->make('partials.notifications-modal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const attendanceBody = document.getElementById('my-attendance-body');
            if (!attendanceBody) return;

            const escapeHtml = (value) => String(value ?? '').replace(/[&<>"']/g, (character) => ({
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;',
            })[character]);

            const formatTime = (value) => {
                if (!value) return '-';
                const [hours, minutes] = value.split(':');
                return new Date(2000, 0, 1, Number(hours), Number(minutes))
                    .toLocaleTimeString([], { hour: 'numeric', minute: '2-digit' });
            };

            const renderAttendance = (records) => {
                if (!records.length) {
                    attendanceBody.innerHTML = '<tr><td colspan="7" class="text-center py-4 text-muted">No attendance records found for today.</td></tr>';
                    return;
                }

                attendanceBody.innerHTML = records.map((record) => {
                    const status = record.status || 'waiting';
                    const statusClass = ['attended', 'present'].includes(status)
                        ? 'bg-success'
                        : (['absent', 'overtime'].includes(status)
                            ? 'bg-danger'
                            : (status === 'ongoing' ? 'bg-primary' : 'bg-warning text-dark'));

                    return `<tr>
                        <td>${escapeHtml(record.class)}</td>
                        <td>${escapeHtml(record.faculty)}</td>
                        <td>${escapeHtml(record.room)}</td>
                        <td>${escapeHtml(formatTime(record.time_in))}</td>
                        <td>${escapeHtml(formatTime(record.time_out))}</td>
                        <td>${escapeHtml(record.course)}</td>
                        <td><span class="badge ${statusClass}">${escapeHtml(status.replaceAll('_', ' ').replace(/^\\w/, (letter) => letter.toUpperCase()))}</span></td>
                    </tr>`;
                }).join('');
            };

            const refreshAttendance = async () => {
                const response = await fetch('<?php echo e(route('dashboard.attendance')); ?>', {
                    headers: { Accept: 'application/json' },
                    cache: 'no-store',
                });
                if (!response.ok) return;

                const data = await response.json();
                renderAttendance(data.attendance || []);
            };

            refreshAttendance().catch((error) => console.error('Attendance refresh error:', error));
            window.setInterval(() => refreshAttendance().catch((error) => console.error('Attendance refresh error:', error)), 2000);
        });
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            document.querySelectorAll('.temporary-schedule-form').forEach((form) => {
                const fields = form.querySelector('.temporary-schedule-fields');
                const confirmation = form.querySelector('.temporary-schedule-confirmation');
                const summary = form.querySelector('[data-confirmation-summary]');
                const reviewButton = form.querySelector('[data-confirmation-review]');
                const backButton = form.querySelector('[data-confirmation-back]');
                const confirmButton = form.querySelector('[data-confirmation-submit]');
                const daySelect = form.querySelector('select[name="Day"]');
                const dateInput = form.querySelector('input[name="date"]');

                dateInput.addEventListener('change', () => {
                    if (!dateInput.value) return;
                    const selectedDate = new Date(`${dateInput.value}T00:00:00`);
                    daySelect.value = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'][selectedDate.getDay()];
                });

                form.addEventListener('submit', (event) => {
                    if (form.dataset.confirmed === 'true') return;

                    event.preventDefault();
                    summary.replaceChildren();
                    form.querySelectorAll('[data-confirm-label]').forEach((input) => {
                        const value = input instanceof HTMLSelectElement
                            ? input.selectedOptions[0]?.textContent.trim()
                            : input.value;
                        const label = document.createElement('dt');
                        label.className = 'col-sm-4 text-muted';
                        label.textContent = input.dataset.confirmLabel;
                        const detail = document.createElement('dd');
                        detail.className = 'col-sm-8';
                        detail.textContent = value || 'Not set';
                        summary.append(label, detail);
                    });

                    fields.classList.add('d-none');
                    confirmation.classList.remove('d-none');
                    reviewButton.classList.add('d-none');
                    backButton.classList.remove('d-none');
                    confirmButton.classList.remove('d-none');
                });

                backButton.addEventListener('click', () => {
                    confirmation.classList.add('d-none');
                    fields.classList.remove('d-none');
                    reviewButton.classList.remove('d-none');
                    backButton.classList.add('d-none');
                    confirmButton.classList.add('d-none');
                });

                confirmButton.addEventListener('click', () => {
                    form.dataset.confirmed = 'true';
                    form.requestSubmit();
                });
            });
        });
    </script>
</body>
</html>
                                            </table>
<?php /**PATH /Volumes/shared file/4th year/capstone project/RFInsiDe/resources/views/myschedule.blade.php ENDPATH**/ ?>