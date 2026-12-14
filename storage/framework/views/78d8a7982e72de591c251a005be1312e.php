<!DOCTYPE html>
<html lang="en">
<head>
    <?php echo $__env->make('partials.favicon', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <?php echo app('Illuminate\Foundation\Vite')(['resources/sass/app.scss', 'resources/js/bootstrap-vendor.js']); ?>
<title>Faculty Schedule Reports</title>
    <style>
        body {
            background: #f5f7fb;
            overflow-x: auto;
            overflow-y: auto;
        }

        .schedule-card {
            border: 1px solid rgba(0, 0, 0, 0.08);
            border-radius: 0.75rem;
            box-shadow: 0 0.125rem 0.75rem rgba(15, 23, 42, 0.08);
            overflow: hidden;
        }

        .schedule-header {
            background: rgba(13, 110, 253, 0.08);
            border-bottom: 1px solid rgba(0, 0, 0, 0.08);
            padding: 1rem 1.25rem;
        }

        .schedule-item {
            border: 1px solid #e9ecef;
            border-radius: 0.75rem;
            background: #fff;
            padding: 1rem;
            margin-bottom: 0.85rem;
        }

        .schedule-item.live {
            border-color: #86b7fe;
            background: rgba(13, 110, 253, 0.04);
        }

        .schedule-time {
            font-weight: 700;
            color: #0d6efd;
        }

        .subject-code {
            font-size: 0.8rem;
            font-weight: 700;
            letter-spacing: 0.05em;
            color: #495057;
            text-transform: uppercase;
        }

        .status-badge {
            border-radius: 999px;
            font-size: 0.7rem;
            font-weight: 700;
            padding: 0.35rem 0.6rem;
        }

        .upcoming-box {
            background: #fff;
            border: 1px solid #e9ecef;
            border-radius: 0.75rem;
            padding: 1rem;
        }

        .room-utilization-progress {
            height: 0.75rem;
        }

        .room-utilization-label {
            font-size: 0.875rem;
        }

        @media (max-width: 767.98px) {
            .schedule-item {
                padding: 0.85rem;
            }
        }
    </style>
</head>
<body>
    <?php echo $__env->make('sidebar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <div class="container-fluid p-5 mt-3">
        <div class="row justify-content-end">
            <div class="col-md-9 shadow-lg">

                <div class=" ">
                    <div class="schedule-header d-flex justify-content-between align-items-center flex-wrap gap-3 ">
                        <div>
                            <h5 class="mb-1 fw-bold text-dark">Faculty Schedule Overview</h5>
                            <small class="text-muted d-block"><?php echo e($todayLabel ?? now()->translatedFormat('l, F d, Y')); ?></small>
                            <small class="text-muted d-block">
                                <?php echo e($currentSemester ?? 'Current Semester'); ?> • <?php echo e($currentSchoolYear ?? 'Current School Year'); ?>

                            </small>

                        </div>
                            <div class="d-flex align-items-end gap-2 flex-wrap">
                                <form method="GET" action="<?php echo e(route('reports')); ?>" class="d-flex align-items-end gap-2">
                                    <div>
                                        <label for="date" class="form-label">Attendance Date</label>
                                        <select class="form-select" id="date" name="date" required>
                                            <option value="">Select attendance date</option>
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $displayrep; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $date): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                                <option value="<?php echo e($date); ?>" <?php if(request('date') == $date): echo 'selected'; endif; ?>>
                                                    <?php echo e(\Illuminate\Support\Carbon::parse($date)->format('F d, Y')); ?>

                                                </option>
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                        </select>
                                    </div>
                                    <button type="submit" class="btn btn-primary">View Attendance</button>
                                </form>

                                <form method="POST" action="<?php echo e(route('reports.generate')); ?>" class="d-flex align-items-end">
                                    <?php echo csrf_field(); ?>
                                    <input type="hidden" name="date" value="<?php echo e(request('date')); ?>">
                                    <button type="submit" class="btn btn-success" <?php echo e(!request('date') ? 'disabled' : ''); ?>>Generate Excel</button>
                                </form>
                            </div>
                        </div>
                    </div>


                 <div class="card-body p-3 p-md-4">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th scope="col">Schedule</th>
                                    <th scope="col">Time In</th>
                                    <th scope="col">Time Out</th>
                                    <th scope="col">Faculty Name</th>
                                    <th scope="col">Course Code</th>
                                    <th scope="col">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $facultySchedules; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $schedule): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                    <tr>
                                        <td ><?php echo e($schedule['start_display']); ?> - <?php echo e($schedule['end_display']); ?></td>
                                        <td><?php echo e($schedule['time_in'] ?? 'N/A'); ?></td>
                                        <td><?php echo e($schedule['time_out'] ?? 'N/A'); ?></td>
                                        <td><?php echo e($schedule['faculty']); ?></td>
                                        <td><?php echo e($schedule['course_code']); ?></td>
                                        <td>
                                            <span class="d-flex align-items-center justify-content-center">
                                                <?php echo e(ucwords(str_replace('_', ' ', $schedule['attendance_status']))); ?>

                                            </span>
                                        </td>
                                    </tr>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                    <tr>
                                        <td colspan="6" class="text-center text-muted">No attendance records found.</td>
                                    </tr>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </tbody>
                        </table>
                        <br>
                    </div>
                  </div>
                </div>
            
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isDean): ?>
                
            <?php
                $availableRoomHoursPerWeek = 80.5;
            ?>
            <div class="col-md-9 d-box justify-content-center mt-5">
                <div class="card rooms-card shadow">
                    <div class="card-header">
                        <h2 class="h5 mb-1">Room Utilization</h2>
                        <p class="text-muted mb-0">Approved permanent schedule time from 07:00 to 6:30, across all seven days</p>
                    </div>

                    <div class="card-body">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $rooms; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $room): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                            <div class="room-utilization-item mb-3">
                            <div class="room-utilization-label d-flex justify-content-between align-items-baseline gap-2 mb-1">
                                    <span class="fw-semibold">
                                        <button
                                            type="button"
                                            class="btn btn-link p-0 text-decoration-none text-body fw-semibold"
                                            data-bs-toggle="collapse"
                                            data-bs-target="#roomSchedules<?php echo e($room->id); ?>"
                                            aria-expanded="false"
                                            aria-controls="roomSchedules<?php echo e($room->id); ?>"
                                            aria-label="Show schedules for <?php echo e($room->room_name); ?>"
                                        >
                                            <?php echo e($room->room_name); ?>

                                        </button>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($room->building?->bldg_abbr): ?>
                                            <span class="text-muted fw-normal">(<?php echo e($room->building->bldg_abbr); ?>)</span>
                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    </span>
                                    <span class="text-muted text-end">
                                        <?php echo e(number_format($room->utilization_percentage, 1)); ?>%
                                        (<?php echo e(number_format($room->scheduled_hours_per_week, 1)); ?> of <?php echo e(number_format($availableRoomHoursPerWeek, 1)); ?> hours/week)
                                    </span>
                                </div>
                                <button
                                    type="button"
                                    class="progress room-utilization-progress border-0 p-0 w-100"
                                    data-bs-toggle="collapse"
                                    data-bs-target="#roomSchedules<?php echo e($room->id); ?>"
                                    aria-expanded="false"
                                    aria-controls="roomSchedules<?php echo e($room->id); ?>"
                                    aria-label="Show schedules for <?php echo e($room->room_name); ?>. Utilization: <?php echo e(number_format($room->utilization_percentage, 1)); ?> percent."
                                >
                                    <span
                                        class="progress-bar"
                                        style="width: <?php echo e($room->utilization_percentage); ?>%;"
                                        aria-hidden="true"
                                    ></span>
                                </button>
                                <div class="collapse mt-2" id="roomSchedules<?php echo e($room->id); ?>">
                                    <div class="border rounded p-3 bg-light">
                                        <h3 class="h6 mb-3">Schedules for <?php echo e($room->room_name); ?></h3>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($room->displaySchedules->isNotEmpty()): ?>
                                            <div class="table-responsive">
                                                <table class="table table-sm table-striped align-middle mb-0">
                                                    <thead>
                                                        <tr>
                                                            <th scope="col">Day</th>
                                                            <th scope="col">Time</th>
                                                            <th scope="col">Class</th>
                                                            <th scope="col">Course</th>
                                                            <th scope="col">Scheduled User</th>
                                                            <th scope="col">Semester / School Year</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $room->displaySchedules; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $roomSchedule): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                                            <tr>
                                                                <td><?php echo e($roomSchedule->day); ?></td>
                                                                <td>
                                                                    <?php echo e(\Illuminate\Support\Carbon::parse($roomSchedule->start_time)->format('g:i A')); ?>

                                                                    - <?php echo e(\Illuminate\Support\Carbon::parse($roomSchedule->end_time)->format('g:i A')); ?>

                                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($roomSchedule->temporary_date): ?>
                                                                        <br><span class="text-muted small"><?php echo e(\Illuminate\Support\Carbon::parse($roomSchedule->temporary_date)->format('M j, Y')); ?></span>
                                                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                                </td>
                                                                <td><?php echo e($roomSchedule->programs?->program_abbr ?? 'Program unavailable'); ?><?php echo e($roomSchedule->year_level); ?><?php echo e($roomSchedule->section); ?></td>
                                                                <td>
                                                                    <?php echo e($roomSchedule->course?->course_code ?? 'Course unavailable'); ?>

                                                                    - <?php echo e($roomSchedule->course?->course_name ?? 'Not recorded'); ?>

                                                                </td>
                                                                <td>
                                                                    <?php echo e(trim(implode(' ', array_filter([
                                                                        $roomSchedule->User?->first_name,
                                                                        $roomSchedule->User?->middle_name,
                                                                        $roomSchedule->User?->last_name,
                                                                    ]))) ?: 'User unavailable'); ?>

                                                                </td>
                                                                <td><?php echo e($roomSchedule->Semester); ?> / <?php echo e($roomSchedule->School_year); ?></td>
                                                            </tr>
                                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                    </tbody>
                                                </table>
                                            </div>
                                        <?php else: ?>
                                            <p class="text-muted mb-0">No schedules assigned to this room.</p>
                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                            <p class="text-muted mb-0">No rooms available to display.</p>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                </div>
            </div>

            

                <div class="col-md-9 mt-4 d-box">
                    <div class="card shadow-lg ">
                        <div class="card-header">
                            <h5>Individual Faculty Load</h5>
                        </div>

                        <div class="card-body">
                            <div class="d-flex flex-wrap gap-2 justify-content-center">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $facultyMembers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $faculty): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                    <?php
                                        $facultyLoadModalId = 'facultyLoadModal' . $faculty->id;
                                        $facultyName = trim($faculty->first_name . ' ' . $faculty->last_name) ?: 'Faculty';
                                        $facultyLoadUnits = (int) ($facultyLoads[$faculty->id] ?? 0);
                                        $facultyOverloadUnits = max($facultyLoadUnits - 18, 0);
                                    ?>
                                    <button
                                        type="button"
                                        class="btn btn-outline-primary rounded-pill"
                                        data-bs-toggle="modal"
                                        data-bs-target="#<?php echo e($facultyLoadModalId); ?>">
                                        <?php echo e($facultyName); ?>

                                    </button>

                                    
                                    <div class="modal fade" id="<?php echo e($facultyLoadModalId); ?>" tabindex="-1" aria-labelledby="<?php echo e($facultyLoadModalId); ?>Label" aria-hidden="true">
                                    
                                        
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title justify-content-center" id="<?php echo e($facultyLoadModalId); ?>Label"><?php echo e($facultyName); ?></h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>

                                                <div class="modal-body ">
                                                    
                                                    <div class="row d-flex justify-content-center">
                                                            <div class="col-md-6">
                                                                <div class="form-label">Academic Rank: <?php echo e($faculty->Academic_rank ?: 'Not recorded'); ?></div>
                                                                <div class="form-label">Educational Attainment: <?php echo e($faculty->educational_attainment ?: 'Not recorded'); ?></div>
                                                                <div class="form-label">Advisory Classes: <?php echo e(collect([$faculty->Advisory_class, $faculty->Advisory_class_2, $faculty->Advisory_class_3])->filter()->implode(', ') ?: 'Not assigned'); ?></div>
                                                                <div class="form-label">No. of Advisees: <?php echo e($faculty->class_count ?? 'Not recorded'); ?></div>
                                                                <div class="form-label">Scholarship: <?php echo e($faculty->scholarship ?: 'Not recorded'); ?></div>
                                                            </div>

                                                            <div class="col-md-6">
                                                                <div class="form-label">Designation: Not recorded</div>
                                                                <div class="form-label">Total Load: <?php echo e($facultyLoadUnits); ?> units</div>
                                                                <div class="form-label">Overload: <?php echo e($facultyOverloadUnits); ?> units</div>
                                                            </div>

                                                            <div class="d-flex col-md-12">
                                                                
                                                            </div>
                                                    </div>

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                    <p class="text-muted mb-0">No faculty available.</p>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>

                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            </div>
        </div>  
    </div>
 </div>
    <?php echo $__env->make('partials.notifications-modal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
</body>

</html><?php /**PATH D:\4th year\capstone project\RFInsiDe\resources\views/reports.blade.php ENDPATH**/ ?>