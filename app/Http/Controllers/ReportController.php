<?php
namespace App\Http\Controllers;

use App\Models\Schedule;
use App\Models\semyr;
use App\Models\Report;
use App\Models\room;
use App\Models\users;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;


class ReportController extends Controller
{
    public function reportDisplay()
    {
        $displayrep = Report::with('attendance_date')
            ->whereDoesntHave('schedule', fn ($query) => $query->where('type', 'temporary'));
        return view('reports', compact('displayrep'));
    }
    public function index(Request $request)
    {
        $selectedDate = $request->query('date');
        $now = $selectedDate ? Carbon::parse($selectedDate) : Carbon::now();
        $todayDate = $now->toDateString();

        $semesterRecord = Report::activeTerm();
        $currentSemester = $semesterRecord?->semester ?? 'Current Semester';
        $currentSchoolYear = $semesterRecord?->school_year ?? 'Current School Year';
        
        $currentUserId = session('user_id');
        $currentUser = \App\Models\users::find($currentUserId);
        $collegeId = (int) ($currentUser?->college_id ?? session('college_id') ?? 0);
        $isDean = (int) ($currentUser?->role ?? 0) === 2;

        $facultyMembers = collect();
        $facultyLoads = collect();
        $rooms = collect();

        if ($isDean && $currentUser?->college_id) {
            $facultyMembers = users::query()
                ->whereIn('role', [2, 3, 4])
                ->where('college_id', $currentUser->college_id)
                ->orderBy('first_name')
                ->orderBy('last_name')
                ->get();

            $facultyLoads = Schedule::query()
                ->with('room:id,room_type')
                ->whereIn('user_id', $facultyMembers->pluck('id'))
                ->where('Semester', $currentSemester)
                ->where('School_year', $currentSchoolYear)
                ->where('type', 'permanent')
                ->where('status', 'approved')
                ->get()
                ->groupBy('user_id')
                ->map(function ($facultySchedules, $facultyId) use ($facultyMembers) {
                    $courseAssignments = $facultySchedules->groupBy(fn ($schedule) => implode('|', [
                        $schedule->course_id,
                        $schedule->program_id,
                        $schedule->year_level,
                        $schedule->section,
                        $schedule->Semester,
                        $schedule->School_year,
                    ]));

                    $courseFte = $courseAssignments->sum(
                        fn ($assignmentSchedules) => \App\Support\FacultyFteCalculator::forSchedules($assignmentSchedules)['subject_fte']
                    );
                    $equivalentLoadCredits = (float) ($facultyMembers->firstWhere('id', $facultyId)?->equivalent_load_credits ?? 0);

                    return round($courseFte + $equivalentLoadCredits, 2);
                });
        }

        // Attendance is the source of report rows. Schedule only supplies
        // the planned class time and course code for each attendance record.
        $attendances = Report::with(['user', 'schedule.course'])
            ->whereDate('attendance_date', $todayDate)
            ->where('status', '!=', 'waiting')
            ->whereDoesntHave('schedule', fn ($query) => $query->where('type', 'temporary'))
            ->when($collegeId > 0, fn ($query) => $query->where('college_id', $collegeId))
            ->get();

        $displayrep = Report::whereNotNull('attendance_date')
            ->where('status', '!=', 'waiting')
            ->whereDoesntHave('schedule', fn ($query) => $query->where('type', 'temporary'))
            ->when($collegeId > 0, fn ($query) => $query->where('college_id', $collegeId))
            ->orderByDesc('attendance_date')
            ->pluck('attendance_date')
            ->filter()
            ->map(fn ($date) => Carbon::parse($date)->toDateString())
            ->unique()
            ->values();

        $facultySchedules = $attendances->map(function ($attendance) use ($now, $todayDate) {
            $schedule = $attendance->schedule;
            $roleLabels = [
                2 => 'Dean',
                3 => 'Faculty',
                4 => 'Program Head',
            ];

            $startDateTime = $schedule?->start_time
                ? Carbon::parse("{$todayDate} {$schedule->start_time}")
                : null;
            $endDateTime = $schedule?->end_time
                ? Carbon::parse("{$todayDate} {$schedule->end_time}")
                : null;

            if ($startDateTime && $endDateTime && $endDateTime->lt($startDateTime)) {
                $endDateTime->addDay();
            }

            $isLive = $startDateTime && $endDateTime
                && $now->toDateString() === $todayDate
                && $now->between($startDateTime, $endDateTime, true);
            $faculty = $attendance->user;

            return [
                'faculty' => trim(($faculty?->first_name ?? '') . ' ' . ($faculty?->last_name ?? '')) ?: 'Faculty',
                'role' => $roleLabels[(int) ($faculty?->role ?? 0)] ?? 'Role ' . (int) ($faculty?->role ?? 0),
                'course_code' => $schedule?->course?->course_code ?? 'N/A',
                'subject' => $schedule?->course?->course_name ?? 'N/A',
                'room' => $attendance->room_id ?? 'N/A',
                'attendance_status' => $attendance->status ?? 'waiting',
                'time_in' => $attendance->time_in,
                'time_out' => $attendance->time_out,
                'day' => $attendance->day,
                'date' => $todayDate,
                'date_display' => $startDateTime?->translatedFormat('D, M d, Y') ?? $todayDate,
                'start' => $startDateTime?->format('H:i:s'),
                'end' => $endDateTime?->format('H:i:s'),
                'start_display' => $startDateTime?->format('g:i A') ?? 'N/A',
                'end_display' => $endDateTime?->format('g:i A') ?? 'N/A',
                'start_datetime' => $startDateTime,
                'end_datetime' => $endDateTime,
                'is_live' => $isLive,
                'label' => $isLive ? 'In progress' : 'Attendance recorded',
            ];
        })->sortBy(fn ($item) => $item['start_datetime']?->timestamp ?? PHP_INT_MAX)->values();

        if ($isDean && $currentUser?->college_id) {
            $rooms = $this->loadRoomUtilizationRooms(
                (int) $currentUser->college_id,
                $semesterRecord?->semester,
                $semesterRecord?->school_year
            );
        }

        $nextClass = $facultySchedules->first();

        return view('reports', [
            'facultySchedules' => $facultySchedules,
            'facultyMembers' => $facultyMembers,
            'facultyLoads' => $facultyLoads,
            'rooms' => $rooms,
            'isDean' => $isDean,
            'nextClass' => $nextClass,
            'todayLabel' => $now->translatedFormat('l, F d, Y'),
            'currentSemester' => $currentSemester,
            'currentSchoolYear' => $currentSchoolYear,
            'displayrep' => $displayrep,
            'selectedDate' => $todayDate,
        ]);
    }

    public function exportRoomUtilization()
    {
        $currentUser = users::find(session('user_id'));
        abort_unless((int) ($currentUser?->role ?? 0) === 2 && $currentUser?->college_id, 403);

        $semesterYear = Report::activeTerm();
        $rooms = $this->loadRoomUtilizationRooms(
            (int) $currentUser->college_id,
            $semesterYear?->semester,
            $semesterYear?->school_year
        );
        $availableRoomHoursPerWeek = 80.5;
        $escape = static fn ($value) => htmlspecialchars((string) ($value ?? 'N/A'), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');

        return response()->streamDownload(function () use ($rooms, $semesterYear, $availableRoomHoursPerWeek, $escape): void {
            echo '<!DOCTYPE html><html><head><meta charset="UTF-8"></head><body>';
            echo '<h2>Room Utilization Report</h2>';
            echo '<p>School year: ' . $escape($semesterYear?->school_year ?? 'N/A')
                . ' | ' . $escape($semesterYear?->semester ?? 'N/A') . '</p>';
            echo '<table border="1"><thead><tr>';
            echo '<th>Room</th><th>Building</th><th>Utilization (%)</th><th>Scheduled Hours / Week</th>';
            echo '<th>Available Hours / Week</th><th>Day</th><th>Time</th><th>Class</th><th>Course Code</th>';
            echo '<th>Course</th><th>Scheduled User</th><th>Semester</th><th>School Year</th>';
            echo '</tr></thead><tbody>';

            foreach ($rooms as $room) {
                $schedules = $room->displaySchedules;
                if ($schedules->isEmpty()) {
                    echo '<tr>';
                    echo '<td>' . $escape($room->room_name) . '</td>';
                    echo '<td>' . $escape($room->building?->bldg_abbr) . '</td>';
                    echo '<td>' . $escape(number_format($room->utilization_percentage, 1)) . '</td>';
                    echo '<td>' . $escape(number_format($room->scheduled_hours_per_week, 1)) . '</td>';
                    echo '<td>' . $escape(number_format($availableRoomHoursPerWeek, 1)) . '</td>';
                    echo '<td colspan="8"></td>';
                    echo '</tr>';
                    continue;
                }

                foreach ($schedules as $schedule) {
                    $facultyName = trim(implode(' ', array_filter([
                        $schedule->User?->first_name,
                        $schedule->User?->middle_name,
                        $schedule->User?->last_name,
                    ])));
                    $className = ($schedule->programs?->program_abbr ?? 'Program unavailable')
                        . $schedule->year_level
                        . $schedule->section;
                    $time = $schedule->start_time && $schedule->end_time
                        ? Carbon::parse($schedule->start_time)->format('g:i A')
                            . ' - ' . Carbon::parse($schedule->end_time)->format('g:i A')
                        : 'Time unavailable';

                    echo '<tr>';
                    echo '<td>' . $escape($room->room_name) . '</td>';
                    echo '<td>' . $escape($room->building?->bldg_abbr) . '</td>';
                    echo '<td>' . $escape(number_format($room->utilization_percentage, 1)) . '</td>';
                    echo '<td>' . $escape(number_format($room->scheduled_hours_per_week, 1)) . '</td>';
                    echo '<td>' . $escape(number_format($availableRoomHoursPerWeek, 1)) . '</td>';
                    echo '<td>' . $escape($schedule->day) . '</td>';
                    echo '<td>' . $escape($time) . ($schedule->temporary_date
                        ? '<br>' . $escape(Carbon::parse($schedule->temporary_date)->format('M j, Y'))
                        : '') . '</td>';
                    echo '<td>' . $escape($className) . '</td>';
                    echo '<td>' . $escape($schedule->course?->course_code) . '</td>';
                    echo '<td>' . $escape($schedule->course?->course_name) . '</td>';
                    echo '<td>' . $escape($facultyName ?: 'User unavailable') . '</td>';
                    echo '<td>' . $escape($schedule->Semester) . '</td>';
                    echo '<td>' . $escape($schedule->School_year) . '</td>';
                    echo '</tr>';
                }
            }

            if ($rooms->isEmpty()) {
                echo '<tr><td colspan="13">No rooms available to display.</td></tr>';
            }

            echo '</tbody></table></body></html>';
        }, 'room-utilization-' . Carbon::now()->format('Y-m-d') . '.xls', [
            'Content-Type' => 'application/vnd.ms-excel; charset=UTF-8',
        ]);
    }

    private function loadRoomUtilizationRooms(int $collegeId, ?string $semester, ?string $schoolYear)
    {
        $rooms = room::query()
            ->with([
                'building',
                'schedules' => fn ($query) => $query
                    ->when(
                        filled($semester) && filled($schoolYear),
                        fn ($query) => $query
                            ->where('Semester', $semester)
                            ->where('School_year', $schoolYear),
                        fn ($query) => $query->whereRaw('1 = 0')
                    )
                    ->select([
                        'id',
                        'room_id',
                        'user_id',
                        'course_id',
                        'program_id',
                        'year_level',
                        'section',
                        'day',
                        'start_time',
                        'end_time',
                        'Semester',
                        'School_year',
                        'type',
                        'status',
                        'temporary_date',
                    ])
                    ->with([
                        'User:id,first_name,middle_name,last_name,role,college_id',
                        'course:id,course_code,course_name',
                        'programs:id,program_abbr',
                    ])
                    ->orderBy('School_year')
                    ->orderBy('Semester')
                    ->orderBy('day')
                    ->orderBy('start_time'),
            ])
            ->get();

        $dayStartMinutes = 7 * 60;
        $dayEndMinutes = 18 * 60 + 30;
        $availableMinutesPerWeek = ($dayEndMinutes - $dayStartMinutes) * 7;

        $rooms->each(function (room $room) use ($dayStartMinutes, $dayEndMinutes, $availableMinutesPerWeek, $collegeId): void {
            $scheduledMinutes = 0;
            $approvedPermanentSchedules = $room->schedules->filter(
                fn ($schedule) => strtolower(trim((string) $schedule->type)) === 'permanent'
                    && strtolower(trim((string) $schedule->status)) === 'approved'
            );

            foreach ($approvedPermanentSchedules->groupBy(fn ($schedule) => substr(strtolower(trim((string) $schedule->day)), 0, 3)) as $daySchedules) {
                $intervals = $daySchedules->map(function ($schedule) use ($dayStartMinutes, $dayEndMinutes): ?array {
                    $start = Carbon::parse($schedule->start_time);
                    $end = Carbon::parse($schedule->end_time);
                    $startMinutes = max($dayStartMinutes, ($start->hour * 60) + $start->minute);
                    $endMinutes = min($dayEndMinutes, ($end->hour * 60) + $end->minute);

                    return $endMinutes > $startMinutes ? [$startMinutes, $endMinutes] : null;
                })->filter()->sortBy(0)->values();

                $currentInterval = null;
                foreach ($intervals as [$start, $end]) {
                    if ($currentInterval === null) {
                        $currentInterval = [$start, $end];
                        continue;
                    }

                    if ($start <= $currentInterval[1]) {
                        $currentInterval[1] = max($currentInterval[1], $end);
                        continue;
                    }

                    $scheduledMinutes += $currentInterval[1] - $currentInterval[0];
                    $currentInterval = [$start, $end];
                }

                if ($currentInterval !== null) {
                    $scheduledMinutes += $currentInterval[1] - $currentInterval[0];
                }
            }

            $room->setAttribute(
                'utilization_percentage',
                round(($scheduledMinutes / $availableMinutesPerWeek) * 100, 1)
            );
            $room->setAttribute('scheduled_hours_per_week', round($scheduledMinutes / 60, 1));
            $room->setRelation(
                'displaySchedules',
                $room->schedules
                    ->filter(fn ($schedule) => (int) ($schedule->User?->college_id ?? 0) === $collegeId)
                    ->values()
            );
        });

        return $rooms;
    }
   
    public function GetAttendance(Request $request)
    {
        $validatedData = $request->validate([
            'user_id' => 'required|integer',
            'schedule_id' => 'required|integer',
            'room_id' => 'required|integer',
            'time_in' => 'nullable|date_format:H:i:s',
            'time_out' => 'nullable|date_format:H:i:s',
            'attendance_date' => 'nullable|date',
            'status' => 'required|string',
        ]);

        $attendanceRecord = Report::CreateAttendance(
            $validatedData['user_id'],
            $validatedData['schedule_id'],
            $validatedData['time_in'] ?? null,
            $validatedData['time_out'] ?? null,
            $validatedData['attendance_date'] ?? null,
            $validatedData['status'],
            null
        );

        return redirect()->back()->with('success', 'Attendance updated successfully.');
    }

    public function generate(Request $request)
    {
        $validated = $request->validate([
            'date' => 'required|date',
        ]);
        $semesterYear = semyr::latest('id')->first();
        $Semester = $semesterYear?->semester ?? 'Current Semester';
        $SchoolYear = $semesterYear?->school_year ?? 'Current School Year';
        $currentUser = \App\Models\users::find(session('user_id'));
        $collegeId = (int) ($currentUser?->college_id ?? session('college_id') ?? 0);
        $reportDate = Carbon::parse($validated['date']);
        $reportDay = $reportDate->format('l');
        $reportShortDay = $reportDate->format('D');

        if ($reportDate->startOfDay()->lessThanOrEqualTo(Carbon::today())) {
            $syncAt = $reportDate->isToday()
                ? Carbon::now()
                : $reportDate->copy()->endOfDay();

            Schedule::with('User')
                ->where(function ($query) use ($reportDay, $reportShortDay) {
                    $query->whereRaw('LOWER(day) LIKE ?', ['%' . strtolower($reportDay) . '%'])
                        ->orWhereRaw('LOWER(day) LIKE ?', ['%' . strtolower($reportShortDay) . '%']);
                })
                ->when($collegeId > 0, fn ($query) => $query->whereHas('User', fn ($userQuery) => $userQuery->where('college_id', $collegeId)))
                ->get()
                ->each(fn ($schedule) => Report::syncForSchedule($schedule, $reportDate->toDateString(), $syncAt));
        }

        $attendanceRecords = Report::with(['user', 'schedule.course'])
            ->whereDate('attendance_date', $reportDate->toDateString())
            ->where('status', '!=', 'waiting')
            ->whereDoesntHave('schedule', fn ($query) => $query->where('type', 'temporary'))
            ->when($collegeId > 0, fn ($query) => $query->where('college_id', $collegeId))
            ->get()
            ->sortBy(fn ($record) => $record->schedule?->start_time ?? '23:59:59');

        $escape = static fn ($value) => htmlspecialchars((string) ($value ?? 'N/A'), ENT_QUOTES, 'UTF-8');

        return response()->streamDownload(function () use ($attendanceRecords, $escape, $reportDate, $Semester, $SchoolYear) {
            echo '<!DOCTYPE html><html><head><meta charset="UTF-8"></head><body>';
            echo '<h2>Attendance Report - ' . $escape($reportDate->format('F d, Y')) . '</h2>';
            echo '<h2>School year: ' . $escape($SchoolYear) . ' | ' . $escape($Semester) . '</h2>';
            echo '<table border="1">';
            echo '<thead><tr><th>Time</th><th>Time In</th><th>Time Out</th><th>Faculty Name</th><th>Course Code</th><th>Status</th></tr></thead><tbody>';

            foreach ($attendanceRecords as $record) {
                $schedule = $record->schedule;
                $faculty = trim(($record->user?->first_name ?? '') . ' ' . ($record->user?->last_name ?? '')) ?: 'N/A';
                echo '<tr>';
                echo '<td>' . $escape($schedule?->start_time) . ' - ' . $escape($schedule?->end_time) . '</td>';
                echo '<td>' . $escape($record->time_in) . '</td>';
                echo '<td>' . $escape($record->time_out) . '</td>';
                echo '<td>' . $escape($faculty) . '</td>';
                echo '<td>' . $escape($schedule?->course?->course_code) . '</td>';
                echo '<td>' . $escape(ucwords(str_replace('_', ' ', $record->status ?? 'waiting'))) . '</td>';
                echo '</tr>';
            }

            if ($attendanceRecords->isEmpty()) {
                echo '<tr><td colspan="6">No attendance records found.</td></tr>';
            }

            echo '</tbody></table></body></html>';
        }, 'attendance-report-' . $reportDate->format('Y-m-d') . '.xls', [
            'Content-Type' => 'application/vnd.ms-excel; charset=UTF-8',
        ]);
    }
    public function IFL(Request $request)
    {
        $user = \App\Models\users::find(session('user_id'));
        $AcademicRank = $user?->Academic_rank ?? 'N/A';
        $EducationalAttainment = $user?->educational_attainment ?? 'N/A';
        $AdvisoryClass = collect([
            $user?->Advisory_class,
            $user?->Advisory_class_2,
            $user?->Advisory_class_3,
        ])->filter()->implode(', ') ?: 'N/A';
        $Scholarship = $user?->scholarship ?? 'N/A';

        $unitscount = Schedule::where('user_id', $user?->id)->sum('units');
        if ($unitscount > 18) {
            $overload = $unitscount - 18;
        } else {
            $overload = 0;
        }
        
            return view('reports', [
            'AcademicRank' => $AcademicRank,
            'EducationalAttainment' => $EducationalAttainment,
            'AdvisoryClass' => $AdvisoryClass,
            'Scholarship' => $Scholarship,
            'unitscount' => $unitscount,
            'overload' => $overload,
        ]);
    }
   
}