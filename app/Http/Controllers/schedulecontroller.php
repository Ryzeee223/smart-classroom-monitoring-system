<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Schedule;
use App\Models\Course;
use App\Models\Programs;
use App\Models\User;
use App\Models\room;
use App\Models\semyr;
use App\Models\college;
use App\Models\ProgramClass;
use Illuminate\Support\Carbon;


class schedulecontroller extends Controller
{
    public function index()
    {
        if (!session('logged_in')) {
            return redirect('/');
        }

        $sessionRole = (int) (session('user_role') ?? 0);

        // Resolve the logged-in user's college
        $collegeId = session('college_id');
        if (!$collegeId && session('user_id')) {
            $collegeId = User::query()
                ->where('id', session('user_id'))
                ->value('college_id');
        }

        // Faculty list includes Dean, Faculty, and Program Head accounts.
        // Non-admin users only see users from their own college.
        $faculty_listQuery = User::whereIn('role', [2, 3, 4]);

        if ($sessionRole !== 1 && $collegeId) {
            $faculty_listQuery->where('college_id', $collegeId);
        }

        $faculty_list = $faculty_listQuery
            ->orderBy('first_name')
            ->orderBy('last_name')
            ->get();

        $schoolYears = semyr::query()
            ->orderBy('id')
            ->get()
            ->pluck('school_year')
            ->unique()
            ->values();

        // Schedules: Program Heads only see their own schedule;
        // Deans see schedules of users in their college;
        // Admin sees all.
        if ($sessionRole === 4) {
            $schedules = Schedule::with('room')
                ->where('user_id', session('user_id'))
                ->get();
        } elseif ($sessionRole !== 1 && $collegeId) {
            $collegeUserIds = User::where('college_id', $collegeId)->pluck('id');
            $schedules = Schedule::with('room')
                ->whereIn('user_id', $collegeUserIds)
                ->get();
        } else {
            $schedules = Schedule::with('room')->get();
        }

        $programs = Programs::all();
        $programClassesQuery = ProgramClass::with('program')
            ->whereHas('program');
        if ($sessionRole !== 1) {
            $programClassesQuery->whereHas('program', fn ($query) => $query->where('college_id', $collegeId ?? 0));
        }
        $programClasses = $programClassesQuery
            ->orderBy('program_id')
            ->orderBy('year_level')
            ->orderBy('section')
            ->get();
        $courses = Course::all();
        $rooms = room::all();



        // Current college name for display (used by the Dean)
        $collegeName = $collegeId ? optional(college::find($collegeId))->college_name : null;

        // Optional: preselect a faculty when arriving from a request approval (e.g. Summer class "set schedule")
        $selectedFacultyId = (int) request('user_id', 0);

        return view('schedules', compact('schedules', 'faculty_list', 'courses', 'schoolYears', 'programs', 'programClasses', 'rooms', 'selectedFacultyId', 'collegeName'));
    }

    public function store(Request $request)
    {
        if (!session('logged_in')) {
            return redirect('/');
        }

        $validatedData = $request->validate([
            'Day' => ['required', 'array', 'min:1'],
            'Day.*' => ['string'],

            'program_class_id' => ['required', 'integer', 'exists:program_classes,id'],
            'Course' => ['required', 'exists:courses,id'],
            'Room' => ['required', 'exists:room,id'],
            'instruction_type' => ['required', 'in:lecture,laboratory'],
            'user_id' => ['required', 'exists:users,id'],
            'sched_Status' => ['required', 'string', 'max:50'],
            'Semester' => ['required', 'string'],
            'School_year' => ['required', 'string'],

            'Start_time' => ['required'],
            'End_time' => ['required'],
        ]);

        $faculty = User::whereIn('role', [2, 3, 4])->findOrFail($validatedData['user_id']);
        $programClass = ProgramClass::with('program')->findOrFail($validatedData['program_class_id']);
        if (!$programClass->program || (int) $programClass->program->college_id !== (int) $faculty->college_id) {
            abort(403, 'The selected class must belong to a program in the faculty member\'s college.');
        }

        if ((int) session('user_role') !== 1) {
            $sessionCollegeId = (int) (User::whereKey(session('user_id'))->value('college_id') ?? session('college_id') ?? 0);
            if ($sessionCollegeId < 1 || (int) $faculty->college_id !== $sessionCollegeId) {
                abort(403, 'You can only schedule faculty from your college.');
            }
        }

        $course = Course::findOrFail($validatedData['Course']);
        $days = array_values(array_unique((array) $validatedData['Day']));

        // 1. Conflict Check Loop
        foreach ($days as $singleDay) {
            $roomConflict = Schedule::where('room_id', $validatedData['Room'])
                ->where('day', $singleDay)
                ->where('School_year', $validatedData['School_year'])
                ->where('Semester', $validatedData['Semester'])
                ->where(function ($query) use ($validatedData) {
                    $query->where('start_time', '<', $validatedData['End_time'])
                          ->where('end_time', '>', $validatedData['Start_time']);
                })
                ->exists();

            if ($roomConflict) {
                return back()->withErrors([
                    'conflict' => "Schedule conflict: Room is already occupied on {$singleDay}."
                ])->withInput();
            }
        }

        // 2. Insert Loop (Creates 1 row per selected day)
        foreach ($days as $singleDay) {
            Schedule::create([
                'user_id'     => $validatedData['user_id'],
                'program_id'  => $programClass->program_id,
                'course_id'   => $validatedData['Course'],
                'room_id'     => $validatedData['Room'],
                'instruction_type' => $validatedData['instruction_type'],
                'year_level'  => $programClass->year_level,
                'section'     => $programClass->section,
                'day'         => $singleDay, // Saves 'Mon', 'Tue', etc.
                'sched_Status' => 'Regular',
                'type'         => 'permanent',
                'status'       => 'approved',
                'start_time'  => $validatedData['Start_time'],
                'end_time'    => $validatedData['End_time'],
                'Semester'    => $validatedData['Semester'],
                'School_year' => $validatedData['School_year'],
                'units'       => $course->fte_units
            ]);
        }
        return redirect()->back()->with('success', 'Schedule added successfully!');

    }

    public function approveTemporary($id)
    {
        if (!session('logged_in') || (int) session('user_role') !== 2) {
            abort(403);
        }

        $collegeId = (int) (User::whereKey(session('user_id'))->value('college_id') ?? session('college_id') ?? 0);
        if ($collegeId < 1) {
            abort(403);
        }

        $schedule = Schedule::query()
            ->where('type', 'temporary')
            ->where('status', 'waiting')
            ->whereHas('User', fn ($query) => $query->where('college_id', $collegeId))
            ->findOrFail($id);

        $schedule->update(['status' => 'approved']);

        return back()->with('success', 'Temporary schedule approved. Attendance will be created during its scheduled time.');
    }

    public function softDelete($id)
    {
        if (!session('logged_in')) {
            return redirect('/');
        }

        $schedule = Schedule::find($id);
        if (!$schedule) {
            return redirect()->back()->with('error', 'Schedule not found.');
        }
        $schedule->delete();

        return redirect()->back()->with('success', 'Schedule archived successfully!');
    }

    public function update(Request $request, $id)
    {
        if (!session('logged_in')) {
            return redirect('/');
        }

        $schedule = Schedule::findOrFail($id);

        $validatedData = $request->validate([
            'Day'        => ['required', 'array', 'min:1'],
            'Day.*'      => ['string', 'in:Mon,Tue,Wed,Thu,Fri,Sat,Sun'],

            'program_id' => ['required', 'exists:programs,id'],
            'Course'     => ['required', 'exists:courses,id'],
            'Room'       => ['required', 'exists:room,id'],
            'instruction_type' => ['required', 'in:lecture,laboratory'],

            'Start_time' => ['required'],
            'End_time'   => ['required'],

            'Semester'    => ['required', 'string'],
            'School_year' => ['required', 'string'],

            'year_level' => ['required', 'string', 'max:50'],
            'section'    => ['required', 'string', 'max:1'],
            'type'       => ['required', 'in:temporary,permanent'],
            'status'     => ['required', 'in:waiting,approved'],
        ]);

        $course = Course::findOrFail($validatedData['Course']);
        $days = array_values(array_unique((array) $validatedData['Day']));

        // Blade submits Course and Room as IDs.
        $courseId = $course->id;
        $roomId = $validatedData['Room'];

        // A schedule row can only hold one day in this schema, so each checked day becomes its own record.
        $schedule->delete();

        foreach ($days as $singleDay) {
            Schedule::create([
                'user_id' => $schedule->user_id,
                'program_id' => $validatedData['program_id'],
                'course_id' => $courseId,
                'room_id' => $roomId,
                'instruction_type' => $validatedData['instruction_type'],
                'year_level' => $validatedData['year_level'],
                'section' => $validatedData['section'],
                'day' => $singleDay,
                'sched_Status' => $schedule->sched_Status,
                'type' => $schedule->type,
                'status' => $schedule->status,
                'temporary_date' => $schedule->temporary_date,
                'start_time' => $validatedData['Start_time'],
                'end_time' => $validatedData['End_time'],
                'Semester' => $validatedData['Semester'],
                'units' => $course->fte_units,
                'School_year' => $validatedData['School_year'],
            ]);
        }

        return redirect()->back()->with('success', 'Schedule updated successfully!');
    }

  
    // this is where the algorithm for checking schedule conflicts will be implemented
    // Receives: day, room_id, start_time, end_time
    // Returns JSON with conflict=true/false
    public function bookingsystem(Request $request)
    {
        if (!session('logged_in')) {
            return response()->json(['error' => 'Unauthenticated.'], 401);
        }

        $validated = $request->validate([
            'day' => ['required', 'string'],
            'room_id' => ['required', 'integer', 'exists:room,id'],
            'start_time' => ['required', 'date_format:H:i:s'],
            'end_time' => ['required', 'date_format:H:i:s', 'after:start_time'],
        ]);

        // conflict rule: same room + same day + overlapping time interval
        // overlap condition: existing.start < new.end AND existing.end > new.start
        $hasConflict = Schedule::query()
            ->where('room_id', $validated['room_id'])
            ->where('day', $validated['day'])
            ->where(function ($q) use ($validated) {
                $q->where('start_time', '<', $validated['end_time'])
                  ->where('end_time', '>', $validated['start_time']);
            })
            ->exists();

        return response()->json([
            'conflict' => $hasConflict,
        ]);
    }
    public function storeTemporary(Request $request)
    {
        if (!session('logged_in') || !in_array((int) session('user_role'), [2, 3, 4], true)) {
            return redirect('/dashboard');
        }

    $userId = session('user_id');
        if (!$userId || !User::whereKey($userId)->exists()) {
            return redirect('/');
        }

        $activeTerm = \App\Models\Report::activeTerm();
        if (!$activeTerm) {
            return back()->withErrors(['term' => 'There is no active semester and school year.'])->withInput();
        }

        $validatedData = $request->validate([
            'program_id' => ['required', 'exists:programs,id'],
            'Course' => ['required', 'exists:courses,id'],
            'Room' => ['required', 'exists:room,id'],
            'year_level' => ['required', 'in:1,2,3,4'],
            'section' => ['required', 'in:A,B,C,D,E,F,G,H,I,J'],
            'Day' => ['required', 'in:Mon,Tue,Wed,Thu,Fri,Sat,Sun'],
            'Start_time' => ['required', 'date_format:H:i:s'],
            'End_time' => ['required', 'date_format:H:i:s', 'after:Start_time'],
            'date' => ['required', 'date_format:Y-m-d', 'after_or_equal:today'],
        ]);

        $course = Course::findOrFail($validatedData['Course']);
        $temporaryDate = Carbon::parse($validatedData['date']);
        $day = $temporaryDate->format('D');
        if ($day !== $validatedData['Day']) {
            return back()->withErrors(['Day' => 'The selected day must match the temporary schedule date.'])->withInput();
        }

        $roomConflict = Schedule::query()
            ->where('room_id', $validatedData['Room'])
            ->where('Semester', $activeTerm->semester)
            ->where('School_year', $activeTerm->school_year)
            ->where(function ($query) use ($day, $temporaryDate) {
                $query->where(function ($regularSchedule) use ($day) {
                    $regularSchedule->whereNull('temporary_date')->where('day', $day);
                })->orWhere('temporary_date', $temporaryDate->toDateString());
            })
            ->where('start_time', '<', $validatedData['End_time'])
            ->where('end_time', '>', $validatedData['Start_time'])
            ->exists();

        if ($roomConflict) {
            return back()->withErrors(['Room' => 'This room is already booked during that time.'])->withInput();
        }

        Schedule::create([
            'user_id' => $userId,
            'program_id' => $validatedData['program_id'],
            'course_id' => $validatedData['Course'],
            'room_id' => $validatedData['Room'],
            'year_level' => $validatedData['year_level'],
            'section' => $validatedData['section'],
            'day' => $day,
            'units' => $course->fte_units,
            'sched_Status' => 'Temporary',
            'start_time' => $validatedData['Start_time'],
            'end_time' => $validatedData['End_time'],
            'Semester' => $activeTerm->semester,
            'School_year' => $activeTerm->school_year,
            'type' => 'temporary',
            'status' => 'waiting',
            'temporary_date' => $temporaryDate->toDateString(),
        ]);

        return back()->with('success', 'Temporary schedule added successfully.');
    }
}
