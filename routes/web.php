<?php

use App\Http\Controllers\RequestController;
use Faker\Guesser\Name;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\Schedule;
use App\Models\semyr;
use App\Models\Report;
use App\Models\users;
use App\Http\Controllers\ReportController;




Route::get('/', function () {
    return view('login');
});

Route::post('/', [App\Http\Controllers\Auth\LoginController::class, 'login'])->name('login');
Route::post('/logout', [App\Http\Controllers\Auth\LoginController::class, 'logout'])->name('logout');

// {{-- 1=admin 2=dean 3=faculty 4=Programhead --}}
Route::get('/dashboard', function () {
    if (!session('logged_in') || !in_array((int) session('user_role'), [1, 2, 3, 4], true)) {
        return redirect('/');
    }
    $userRole = (int) (session('user_role') ?? 0);
    $currentUserId = session('user_id') ?? auth()->id();
    $currentUser = \App\Models\users::find($currentUserId);
    $userCollegeId = $currentUser ? (int) $currentUser->college_id : (int) (session('college_id') ?? 0);

    // Scope recent faculty and counts to the logged-in user's college when available
    if ($userRole === 2 && $userCollegeId > 0) {
        $recent_faculty = \App\Models\users::whereIn('role', [2, 3, 4])
            ->where('college_id', $userCollegeId)
            ->latest('created_at')
            ->take(5)
            ->get();

        $faculty_count = \App\Models\users::whereIn('role', [2, 3, 4])
            ->where('acc_status', 1)
            ->where('college_id', $userCollegeId)
            ->count();

        $pending_count = \App\Models\users::where('acc_status', 0)
            ->where('college_id', $userCollegeId)
            ->count();

        // Leave requests are scoped to the Dean's college.
        $requests = \Illuminate\Support\Facades\DB::table('requests')
            ->join('users', 'users.id', '=', 'requests.user_id')
            ->whereIn('users.role', [2, 3, 4])
            ->where('users.college_id', $userCollegeId)
            ->where('requests.status', 'pending')
            ->select(
                'users.first_name',
                'users.last_name',
                'users.id as user_id',
                'users.role',
                'requests.id',
                'requests.letter',
                'requests.reason',
                'requests.status',
                'requests.created_at'
            )
            ->orderByDesc('requests.created_at')
            ->get();

        $req = $requests->groupBy('user_id');
    } else {
        $recent_faculty = \App\Models\users::whereIn('role', [2, 3, 4])
            ->when($userCollegeId > 0, fn ($query) => $query->where('college_id', $userCollegeId))
            ->latest('created_at')
            ->take(5)
            ->get();

        $faculty_count = \App\Models\users::whereIn('role', [2, 3, 4])->where('acc_status', 1)->count();
        $pending_count = \App\Models\users::where('acc_status', 0)->count();

        $req = collect();
    }

    $role_name = match ($userRole) {
        1 => 'Admin',
        2 => 'Dean',
        3 => 'Faculty',
        4 => 'Program Head',
        default => 'Unknown',
    };

// 1. Current Date/Time Setup
$now = \Illuminate\Support\Carbon::now();
$todayDate = $now->toDateString();
$todayFull = $now->format('l'); // e.g., "Monday"
$todayShort = $now->format('D'); // e.g., "Mon"
$activeTerm = Report::activeTerm();

// 2. Fetch Static UI Dropdowns
$buildings = \App\Models\bldg::all();
$rooms = \App\Models\room::with('building')->get();
$currentDeans = \App\Models\users::where('role', 2)
    ->when($userCollegeId > 0, fn ($q) => $q->where('college_id', $userCollegeId))
    ->orderBy('last_name')
    ->orderBy('first_name')
    ->get();

// 3. Retrieve Base Schedules for Today
$schedulesQuery = \App\Models\Schedule::with(['User', 'course', 'room', 'Program'])
    ->when(
        $activeTerm,
        fn ($query) => $query
            ->where('School_year', $activeTerm->school_year)
            ->where('Semester', $activeTerm->semester),
        fn ($query) => $query->whereRaw('1 = 0')
    )
    ->where(function ($q) use ($todayFull, $todayShort) {
        $q->whereRaw('LOWER(day) LIKE ?', ['%' . strtolower($todayFull) . '%'])
          ->orWhereRaw('LOWER(day) LIKE ?', ['%' . strtolower($todayShort) . '%']);
    })
    ->orderBy('start_time', 'asc');

// Role-based scope for today's schedules
if ($userRole === 2) {
    $facultyIds = \App\Models\users::where('college_id', $userCollegeId)->pluck('id');
    $schedulesQuery->whereIn('user_id', $facultyIds);
} elseif (in_array($userRole, [3, 4], true)) {
    $schedulesQuery->where('user_id', $currentUserId);
}

$todaySchedules = $schedulesQuery->get();

$attendanceBySchedule = Report::whereDate('attendance_date', $todayDate)
    ->whereIn('schedule_id', $todaySchedules->pluck('id'))
    ->get()
    ->keyBy('schedule_id');

$attendanceClasses = $todaySchedules
    ->whereBetween('start_time', ['07:00:00', '18:00:00'])
    ->map(function ($schedule) use ($now, $todayDate, $attendanceBySchedule) {
        $start = \Illuminate\Support\Carbon::parse("{$todayDate} {$schedule->start_time}");
        $end = \Illuminate\Support\Carbon::parse("{$todayDate} {$schedule->end_time}");
        if ($end->lt($start)) $end->addDay();

        $attendance = $attendanceBySchedule->get($schedule->id);

        // Ended classes are synchronized above but are not shown in the live grid.
        if ($end->lt($now)) return null;

        return [
            'id' => $schedule->id,
            'faculty' => trim(($schedule->User?->first_name ?? '') . ' ' . ($schedule->User?->last_name ?? '')) ?: 'Faculty',
            'course_code' => $schedule->course?->course_code ?? 'N/A',
            'subject' => $schedule->course?->course_name ?? 'N/A',
            'room' => $schedule->room?->room_name ?? 'N/A',
            'start' => $start->format('H:i:s'),
            'end' => $end->format('H:i:s'),
            'start_display' => $start->format('g:i A'),
            'end_display' => $end->format('g:i A'),
            'is_live' => $now->between($start, $end, true),
            'status' => $attendance?->status ?? 'waiting',
            'time_in' => $attendance?->time_in,
        ];
    })->filter()->values();

// 6. Final Attendance for Current User
$myAttendance = Report::with(['schedule.user', 'schedule.course', 'schedule.room'])
    ->whereDate('attendance_date', $todayDate)
    ->where('user_id', $currentUserId)
    ->where(function ($query) use ($currentUserId, $todayFull, $todayShort, $activeTerm) {
        $query->whereHas('schedule', function ($scheduleQuery) use ($currentUserId, $todayFull, $todayShort, $activeTerm) {
            $scheduleQuery->where('user_id', $currentUserId)
                ->where('School_year', $activeTerm?->school_year ?? '')
                ->where('Semester', $activeTerm?->semester ?? '')
                ->where(function ($dayQuery) use ($todayFull, $todayShort) {
                    $dayQuery->whereRaw('LOWER(day) LIKE ?', ['%' . strtolower($todayFull) . '%'])
                        ->orWhereRaw('LOWER(day) LIKE ?', ['%' . strtolower($todayShort) . '%']);
                });
        })->orWhere(function ($openAttendanceQuery) use ($currentUserId) {
            $openAttendanceQuery->whereNotNull('time_in')
                ->whereNull('time_out')
                ->whereHas('schedule', fn ($scheduleQuery) => $scheduleQuery->where('user_id', $currentUserId));
        });
    })
    ->get()
    ->sortBy(fn ($a) => $a->schedule?->start_time ?? '23:59:59')
    ->values();

return view('dashboard', compact(
    'recent_faculty', 'role_name', 'faculty_count', 'pending_count',
    'req', 'buildings', 'rooms', 'currentDeans', 'attendanceClasses', 'myAttendance'
));
});

Route::get('/dashboard/attendance', function () {
    $userId = session('user_id') ?? auth()->id();

    if (!$userId) {
        return response()->json(['attendance' => []], 401);
    }

    $today = now();
    $todayDay = $today->format('l');
    $todayShort = $today->format('D');
    $activeTerm = Report::activeTerm();

    $attendance = Report::with(['schedule.user', 'schedule.course', 'schedule.room'])
        ->whereDate('attendance_date', now()->toDateString())
        ->where('user_id', $userId)
        ->where(function ($query) use ($userId, $todayDay, $todayShort, $activeTerm) {
            $query->whereHas('schedule', function ($scheduleQuery) use ($userId, $todayDay, $todayShort, $activeTerm) {
                $scheduleQuery->where('user_id', $userId)
                    ->where('School_year', $activeTerm?->school_year ?? '')
                    ->where('Semester', $activeTerm?->semester ?? '')
                    ->where(function ($dayQuery) use ($todayDay, $todayShort) {
                        $dayQuery->whereRaw('LOWER(day) LIKE ?', ['%' . strtolower($todayDay) . '%'])
                            ->orWhereRaw('LOWER(day) LIKE ?', ['%' . strtolower($todayShort) . '%']);
                    });
            })->orWhere(function ($openAttendanceQuery) use ($userId) {
                $openAttendanceQuery->whereNotNull('time_in')
                    ->whereNull('time_out')
                    ->whereHas('schedule', fn ($scheduleQuery) => $scheduleQuery->where('user_id', $userId));
            });
        })
        ->get()
        ->sortBy(fn ($record) => $record->schedule?->start_time ?? '23:59:59')
        ->values()
        ->map(fn ($record) => [
            'id' => $record->id,
            'class' => $record->schedule?->course?->course_code ?? 'N/A',
            'faculty' => trim(($record->schedule?->user?->first_name ?? '') . ' ' . ($record->schedule?->user?->last_name ?? '')) ?: 'N/A',
            'room' => $record->schedule?->room?->room_name ?? 'N/A',
            'time_in' => $record->time_in,
            'time_out' => $record->time_out,
            'course' => $record->schedule?->course?->course_name ?? 'N/A',
            'status' => $record->status ?? 'waiting',
        ]);

    return response()->json(['attendance' => $attendance]);
})->name('dashboard.attendance');

Route::get('/college', function(){
    return view('college');

})->name('college');

Route::get('/approve/{id?}', [App\Http\Controllers\RequestController::class, 'show'])->name('approval');
Route::get('/notifications/modal', [App\Http\Controllers\RequestController::class, 'show'])->name('notifications.modal');

Route::get('/schedules', [App\Http\Controllers\schedulecontroller::class, 'index'])->name('schedules');
Route::get('/myschedule', [App\Http\Controllers\schedulecontroller::class, 'temporary'])->name('myschedule');

Route::get('/myschedule', function () {
    if (!session('logged_in') || !in_array((int) session('user_role'), [2, 3, 4], true)) {
        return redirect('/dashboard');
    }

    $user_id = session('user_id');
    $current_user = \App\Models\User::with(['researchEngagements', 'extensionEngagements'])->find($user_id);
    $schedules = \App\Models\Schedule::where('user_id', $user_id)->get();
    $programs = \App\Models\Programs::all();
    $courses = \App\Models\Course::all();
    $rooms = \App\Models\room::all();
    $terms = \App\Models\semyr::query()->orderByDesc('id')->get();

    $today = now();
    $todayFull = $today->format('l');
    $todayShort = $today->format('D');
    $activeTerm = Report::activeTerm();
    $normalizeAdvisoryClassCode = static fn ($value) => strtoupper(
        preg_replace('/[^A-Z0-9]/', '', (string) $value) ?? ''
    );
    $storedAdvisoryClassCodes = collect([
        $current_user?->Advisory_class,
        $current_user?->Advisory_class_2,
        $current_user?->Advisory_class_3,
    ])->filter(fn ($code) => trim((string) $code) !== '')->values();
    $availableAdvisoryClasses = $storedAdvisoryClassCodes->isEmpty()
        ? collect()
        : \App\Models\ProgramClass::with('program')
            ->whereHas('program', fn ($query) => $query->where('college_id', $current_user?->college_id ?? 0))
            ->get();
    $advisoryClassDetails = $storedAdvisoryClassCodes
        ->map(function ($storedCode) use ($normalizeAdvisoryClassCode, $availableAdvisoryClasses) {
            $normalizedCode = $normalizeAdvisoryClassCode($storedCode);
            $programClass = $availableAdvisoryClasses->first(fn ($class) => $normalizeAdvisoryClassCode(
                $class->program->program_abbr . $class->year_level . $class->section
            ) === $normalizedCode);

            return [
                'code' => $programClass
                    ? strtoupper($programClass->program->program_abbr . $programClass->year_level . $programClass->section)
                    : trim((string) $storedCode),
                'class_count' => $programClass?->class_count,
            ];
        })
        ->values();
    $compactScheduleDays = function ($dayValues) {
        $dayLabels = [
            'mon' => 'M',
            'monday' => 'M',
            'tue' => 'T',
            'tues' => 'T',
            'tuesday' => 'T',
            'wed' => 'W',
            'wednesday' => 'W',
            'thu' => 'Th',
            'thur' => 'Th',
            'thurs' => 'Th',
            'thursday' => 'Th',
            'fri' => 'F',
            'friday' => 'F',
            'sat' => 'Sa',
            'saturday' => 'Sa',
            'sun' => 'Su',
            'sunday' => 'Su',
        ];
        $dayOrder = [
            'm' => 0,
            't' => 1,
            'w' => 2,
            'th' => 3,
            'f' => 4,
            'sa' => 5,
            'su' => 6,
        ];
        $days = collect($dayValues)
            ->map(function ($day) use ($dayLabels) {
                $dayName = trim((string) $day);

                return $dayLabels[strtolower($dayName)] ?? ($dayName !== '' ? $dayName : 'Day not set');
            })
            ->unique()
            ->sortBy(fn ($day) => $dayOrder[strtolower((string) $day)] ?? 7)
            ->values();

        return $days->count() > 1 ? $days->implode('') : ($days->first() ?? 'Day not set');
    };
    $groupedSchedules = $schedules
        ->groupBy(fn ($schedule) => trim(($schedule->Semester ?? 'N/A') . ' ' . ($schedule->School_year ?? 'N/A')))
        ->map(function ($termSchedules) use ($compactScheduleDays) {
            return $termSchedules
                ->groupBy(function ($schedule) {
                    if ($schedule->type === 'temporary') {
                        return 'temporary|' . $schedule->id;
                    }

                    return implode('|', [
                        $schedule->course_id,
                        $schedule->program_id,
                        $schedule->year_level,
                        $schedule->section,
                        $schedule->start_time,
                        $schedule->end_time,
                        $schedule->room_id,
                        $schedule->sched_Status,
                        $schedule->status,
                    ]);
                })
                ->map(function ($matchingSchedules) use ($compactScheduleDays) {
                    $schedule = $matchingSchedules->first();
                    $schedule->setAttribute(
                        'compact_day',
                        $schedule->type === 'temporary'
                            ? null
                            : $compactScheduleDays($matchingSchedules->pluck('day'))
                    );

                    return $schedule;
                });
        });
    $displayScheduleCount = $groupedSchedules->sum(fn ($termSchedules) => $termSchedules->count());
    $iflAssignments = collect();

    if ($activeTerm) {
        $iflSchedules = \App\Models\Schedule::with(['course', 'programs', 'room'])
            ->where('user_id', $user_id)
            ->where('Semester', $activeTerm->semester)
            ->where('School_year', $activeTerm->school_year)
            ->where('type', 'permanent')
            ->orderBy('start_time')
            ->orderBy('id')
            ->get();
        $programClassCounts = \App\Models\ProgramClass::query()
            ->whereIn('program_id', $iflSchedules->pluck('program_id')->unique())
            ->get()
            ->keyBy(fn ($programClass) => implode('|', [
                $programClass->program_id,
                $programClass->year_level,
                $programClass->section,
            ]));

        $iflAssignments = $iflSchedules
            ->groupBy(fn ($schedule) => implode('|', [
                $schedule->course_id,
                $schedule->program_id,
                $schedule->year_level,
                $schedule->section,
            ]))
            ->map(function ($classSchedules) use ($compactScheduleDays, $programClassCounts) {
                $schedule = $classSchedules->first();
                $fte = \App\Support\FacultyFteCalculator::forSchedules($classSchedules);
                $programClassKey = implode('|', [
                    $schedule->program_id,
                    $schedule->year_level,
                    $schedule->section,
                ]);

                return [
                    'course' => $schedule->course,
                    'program' => $schedule->programs,
                    'year_level' => $schedule->year_level,
                    'section' => $schedule->section,
                    'lecture_fte' => $fte['lecture_fte'],
                    'lab_fte' => $fte['lab_fte'],
                    'class_count' => $programClassCounts->get($programClassKey)?->class_count,
                    'meetings' => $classSchedules
                        ->groupBy(fn ($meeting) => implode('|', [
                            $meeting->start_time ?? '',
                            $meeting->end_time ?? '',
                            $meeting->room_id ?? '',
                        ]))
                        ->map(function ($sameTimeSchedules) use ($compactScheduleDays) {
                            $meeting = $sameTimeSchedules->first();
                            $time = $meeting->start_time && $meeting->end_time
                                ? \Illuminate\Support\Carbon::parse($meeting->start_time)->format('g:i A')
                                    . ' - '
                                    . \Illuminate\Support\Carbon::parse($meeting->end_time)->format('g:i A')
                                : 'Time not set';

                            return [
                                'time' => $time,
                                'day' => $compactScheduleDays($sameTimeSchedules->pluck('day')),
                                'room' => $meeting->room?->room_name ?? 'N/A',
                            ];
                        })
                        ->values(),
                    'units' => $fte['subject_fte'],
                ];
            })
            ->values();
    }

    $equivalentLoadCredits = (float) ($current_user?->equivalent_load_credits ?? 0);
    $iflTotalUnits = round((float) $iflAssignments->sum('units') + $equivalentLoadCredits, 2);
    $iflOverloadUnits = round(max($iflTotalUnits - 18, 0), 2);
    $iflAssignments = \App\Support\FacultyFteCalculator::markOverloadAssignments(
        $iflAssignments,
        $equivalentLoadCredits
    );

    $myAttendance = Report::with(['schedule.user', 'schedule.course', 'schedule.room'])
        ->whereDate('attendance_date', $today->toDateString())
        ->where('user_id', $user_id)
        ->where(function ($query) use ($user_id, $todayFull, $todayShort, $activeTerm) {
            $query->whereHas('schedule', function ($scheduleQuery) use ($user_id, $todayFull, $todayShort, $activeTerm) {
                $scheduleQuery->where('user_id', $user_id)
                    ->where('School_year', $activeTerm?->school_year ?? '')
                    ->where('Semester', $activeTerm?->semester ?? '')
                    ->where(function ($dayQuery) use ($todayFull, $todayShort) {
                        $dayQuery->whereRaw('LOWER(day) LIKE ?', ['%' . strtolower($todayFull) . '%'])
                            ->orWhereRaw('LOWER(day) LIKE ?', ['%' . strtolower($todayShort) . '%']);
                    });
            })->orWhere(function ($openAttendanceQuery) use ($user_id) {
                $openAttendanceQuery->whereNotNull('time_in')
                    ->whereNull('time_out')
                    ->whereHas('schedule', fn ($scheduleQuery) => $scheduleQuery->where('user_id', $user_id));
            });
        })
        ->get()
        ->sortBy(fn ($attendance) => $attendance->schedule?->start_time ?? '23:59:59')
        ->values();

    return view('myschedule', compact(
        'current_user',
        'schedules',
        'programs',
        'courses',
        'rooms',
        'terms',
        'activeTerm',
        'advisoryClassDetails',
        'myAttendance',
        'groupedSchedules',
        'displayScheduleCount',
        'iflAssignments',
        'iflTotalUnits',
        'iflOverloadUnits',
        'equivalentLoadCredits'
    ));
})->name('myschedule');



Route::get('school-year-settings', function () {
    return view('partials.school-year-settings');
})->name('school-year-settings');
Route::post('school-year-settings', function (Illuminate\Http\Request $request) {
    $validatedData = $request->validate([
        'school_year' => 'required|string',
        'semester' => 'required|string',
    ]);

    
    \App\Models\semyr::create([
        'Semester' => $validatedData['semester'],
        'School_year' => $validatedData['school_year'],
    ]);

    return redirect()->back()->with('success', 'School year and semester settings updated successfully!');
})->name('school-year-settings.update');


Route::get('/course', function () {
    return view('course');
})->name('course');



Route::get('/settings/school-year', [App\Http\Controllers\semyrController::class, 'schoolYearSettings'])->name('settings.school_year');
Route::post('/settings/change-school-year', [App\Http\Controllers\semyrController::class, 'store'])->name('settings.store_school_year');   


Route::get('/profile', [App\Http\Controllers\ProfileController::class, 'show'])->name('profile');
Route::post('/profile', [App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');
Route::get('/profile/picture/{user}', [App\Http\Controllers\ProfileController::class, 'picture'])->name('profile.picture');
Route::post('/profile/name', [App\Http\Controllers\ProfileController::class, 'updateName'])->name('profile.name.update');
Route::post('/profile/request', [App\Http\Controllers\RequestController::class, 'storeRequest'])->name('profile.request.store');


Route::post('/schedules/store', [App\Http\Controllers\schedulecontroller::class, 'store'])->name('schedules.store');
Route::post('/myschedule/temporary', [App\Http\Controllers\schedulecontroller::class, 'storeTemporary'])->name('myschedule.temporary.store');
Route::post('/schedules/{id}/temporary/approve', [App\Http\Controllers\schedulecontroller::class, 'approveTemporary'])->name('schedules.temporary.approve');
Route::put('/schedules/{id}', [App\Http\Controllers\schedulecontroller::class, 'update'])->name('schedules.update');
Route::delete('/schedules/{id}/archive', [App\Http\Controllers\schedulecontroller::class, 'softDelete'])->name('schedules.archive');

// Conflict checker (booking system)
Route::post('/schedules/bookingsystem', [App\Http\Controllers\schedulecontroller::class, 'bookingsystem'])->name('schedules.bookingsystem');

Route::get('/programs', [\App\Http\Controllers\ProgramController::class, 'index'])->name('programs');
Route::post('/programs', [\App\Http\Controllers\ProgramController::class, 'store'])->name('programs.store');
Route::post('/program-classes', [\App\Http\Controllers\ProgramController::class, 'storeClassAssignment'])->name('programs.classes.store');
Route::get('/programs/{programs}/edit', [\App\Http\Controllers\ProgramController::class, 'edit'])->name('programs.edit');
Route::put('/programs/{programs}', [\App\Http\Controllers\ProgramController::class, 'update'])->name('programs.update');
Route::delete('/programs/{programs}/archive', [\App\Http\Controllers\ProgramController::class, 'softDelete'])->name('programs.archive');

Route::get('/settings', [App\Http\Controllers\AdminController::class, 'settings'])->name('settings');
Route::post('/settings/assign_rfid', [App\Http\Controllers\AdminController::class, 'assignRfid'])->name('settings.assign_rfid');
Route::post('/settings/reset_password', [App\Http\Controllers\AdminController::class, 'resetPassword'])->name('settings.reset_password');
Route::post('/settings/reset_user_password', [App\Http\Controllers\AdminController::class, 'resetAnyUserPassword'])->name('settings.reset_user_password');



Route::get('/users', [App\Http\Controllers\AdminController::class, 'index'])->name('users.index');
Route::post('/users', [App\Http\Controllers\AdminController::class, 'store'])->name('users.store');
Route::get('/users/{id}/edit', [App\Http\Controllers\userscontroller::class, 'edit'])->name('users.edit');
Route::put('/users/{id}', [App\Http\Controllers\userscontroller::class, 'update'])->name('users.update');
Route::put('/users/{id}/ifl', [App\Http\Controllers\userscontroller::class, 'updateIfl'])->name('users.ifl.update');
Route::delete('/users/{id}/archive', [App\Http\Controllers\userscontroller::class, 'softDelete'])->name('users.archive');

Route::get('/course', [App\Http\Controllers\CourseController::class, 'index'])->name('course');
Route::post('/course', [App\Http\Controllers\CourseController::class, 'store'])->name('course.store');
Route::get('/course/{course}/edit', [App\Http\Controllers\CourseController::class, 'edit'])->name('course.edit');
Route::put('/course/{course}', [App\Http\Controllers\CourseController::class, 'update'])->name('course.update');
Route::delete('/course/{course}/archive', [App\Http\Controllers\CourseController::class, 'softDelete'])->name('course.archive');

Route::get('/college', [App\Http\Controllers\collegecontroller::class, 'index'])->name('college');
Route::post('/college', [App\Http\Controllers\collegecontroller::class, 'store'])->name('college.store');

Route::get('/college/{college}/edit', [App\Http\Controllers\collegecontroller::class, 'edit'])->name('college.edit');
Route::put('/college/{college}', [App\Http\Controllers\collegecontroller::class, 'update'])->name('college.update');
Route::delete('/college/{college}/archive', [App\Http\Controllers\collegecontroller::class, 'softDelete'])->name('college.archive');

Route::post('/rooms/', [App\Http\Controllers\room_bldg_controller::class, 'storeRoom'])->name('storeRoom.store');
Route::get('/rooms/', [App\Http\Controllers\room_bldg_controller::class, 'show'])->name('rooms.index');
Route::get('/dashboard', [App\Http\Controllers\room_bldg_controller::class, 'display'])->name('dashboard');

Route::post('/rooms/store', [App\Http\Controllers\room_bldg_controller::class, 'storeBldg'])->name('storeBldg.store');
Route::get('/rooms/{id}', [App\Http\Controllers\room_bldg_controller::class, 'show']);
Route::delete('/buildings/{id}/archive', [App\Http\Controllers\room_bldg_controller::class, 'softDeleteBuilding'])->name('building.archive');
Route::delete('/rooms/{id}/archive', [App\Http\Controllers\room_bldg_controller::class, 'softDeleteRoom'])->name('room.archive');

Route::post('/requests/approve/{id}', [App\Http\Controllers\RequestController::class, 'approval'])->name('requests.approve');
Route::post('/requests/decline/{id}', [App\Http\Controllers\RequestController::class, 'decline'])->name('requests.decline');
Route::get('/notifications-modal', [RequestController::class, 'show'])->name('request.show');

Route::get('/partials.approve',function() {
    return view('partials.approve');
})->name('approve');

Route::get('/partials.approve/{id}',[App\Http\Controllers\RequestController::class, 'showreason'])->name('showReason');
Route::get('/partials.notifications-modal/{id}',[App\Http\Controllers\RequestController::class, 'showreason'])->name('showReqReason');

Route::get('/reports', [ReportController::class, 'index'])->name('reports');
Route::get('/reports/room-utilization/export', [ReportController::class, 'exportRoomUtilization'])->name('reports.room-utilization.export');

Route::post('/reports/generate', [ReportController::class, 'generate'])->name('reports.generate');
Route::get('/reports/ifl', [ReportController::class, 'showIFL'])->name('reports.ifl');