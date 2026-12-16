<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\users;
use App\Models\room;
use App\Models\bldg;
use App\Models\college;
use App\Models\Schedule;
use App\Models\Report;
use Illuminate\Support\Carbon;

class room_bldg_controller extends Controller
{
    public function storeRoom(Request $request)
    {
        if (!session('logged_in')) {
            return redirect('/');
        }

        $request->validate([
            'room_name' => 'required|string|max:170',
            'room_type' => 'required|string|max:40',
            'bldg_id'   => 'nullable|exists:building,id',

        ]);

        room::create([
            'room_name' => $request->input('room_name'),
            'room_type' => $request->input('room_type'),
            'bldg_id'   => $request->input('bldg_id') ?? null,
        ]);

        return redirect()->back()->with('success', 'Room created successfully.');
    }

    public function softDeleteBuilding($id)
    {
        if (!session('logged_in')) {
            return redirect('/');
        }

        $building = bldg::find($id);
        if (!$building) {
            return redirect()->back()->with('error', 'Building not found.');
        }

        $building->delete();
        return redirect()->back()->with('success', 'Building archived.');
    }

    public function softDeleteRoom($id)
    {
        if (!session ('logged_in')){
            return redirect('/');
        }
        $roomModel = room::find($id);
        if (!$roomModel) {
            return redirect()->back()->with('error', 'Room not found.');
        }

        $roomModel->delete();
        return redirect()->back()->with('success', 'Room archived.');

    }


    public function storeBldg(Request $request)
    {
        if (!session('logged_in')) {
            return redirect('/');
        }

       
        $request->validate([
            'bldg_name' => 'required|string|max:150',
            'bldg_abbr' => 'required|string|max:100|unique:building,bldg_abbr',
            'college_id' => 'nullable|exists:college,id',
        ]);

        bldg::create([
            'bldg_name' => $request->input('bldg_name'),
            'bldg_abbr' => $request->input('bldg_abbr'),
            'college_id'=> $request->input('college_id') ?? null,
        ]);
        return redirect()->route('rooms.index')->with('success', 'Building created successfully.');
    }

    public function showrm(Request $request)
    {
        $roomnm = room::with('room_name')->get();
        return view('rooms', compact('rooms'));
    }

    public function show()
    {
        $bldgModel = bldg::all();
        $colleges = college::all();

        // Existing rooms to display in the UI
        $rooms = room::query()
            ->with('building')
            ->get();

        return view('rooms', compact('bldgModel', 'colleges', 'rooms'));
        
    }

    public function display()
    {
        $buildings = bldg::all();

        // Load rooms with their related buildings so the dashboard can render by clicking a building
        $rooms = room::query()
            ->with('building')
            ->get();

        $countRoom =room::count();
        $occupiedRooms =room::where('status', 'occupied')->count();

        // display faculty count
        if (!session('logged_in')){
            return redirect('/');
        }

        $userId = (int) (session('user_id') ?? 0);
        $currentUser = $userId ? users::find($userId) : null;
        $userColId = session('college_id') ?: $currentUser?->college_id;
        $facultyCount = users::where('college_id', $userColId)->count();
        $userRole = (int) ($currentUser?->role ?? session('user_role') ?? 0);
        $fullName = trim(implode(' ', array_filter([
            $currentUser?->first_name,
            $currentUser?->middle_name,
            $currentUser?->last_name,
        ])));
        $currentCollege = $currentUser?->college_id
            ? college::find($currentUser->college_id)
            : null;
        $currentCollegeName = $currentCollege?->abbreviation
            ?: $currentCollege?->college_name;
        $roleName = match ($userRole) {
            1 => 'Admin',
            2 => 'Dean',
            3 => 'Faculty',
            4 => 'Program Head',
            default => 'Unknown',
        };
        $today = Carbon::now();
        $todayDate = $today->toDateString();
        $todayFull = $today->format('l');
        $todayShort = $today->format('D');
        $activeTerm = Report::activeTerm();

        $scheduleQuery = Schedule::with(['User', 'course', 'room', 'Program'])
            ->when(
                $activeTerm,
                fn ($query) => $query
                    ->where('School_year', $activeTerm->school_year)
                    ->where('Semester', $activeTerm->semester),
                fn ($query) => $query->whereRaw('1 = 0')
            )
            ->where(function ($query) use ($todayFull, $todayShort) {
                $query->whereRaw('LOWER(day) LIKE ?', ['%' . strtolower($todayFull) . '%'])
                    ->orWhereRaw('LOWER(day) LIKE ?', ['%' . strtolower($todayShort) . '%']);
            });

        if ($userRole === 2) {
            $scheduleQuery->whereHas('User', fn ($query) => $query->where('college_id', $userColId));
        } elseif (in_array($userRole, [3, 4], true)) {
            $scheduleQuery->where('user_id', $userId);
        }

        $todaySchedules = $scheduleQuery->orderBy('start_time')->get();
        $attendanceBySchedule = Report::whereDate('attendance_date', $todayDate)
            ->whereIn('schedule_id', $todaySchedules->pluck('id'))
            ->get()
            ->keyBy('schedule_id');

        $upcomingClasses = $todaySchedules->map(function (Schedule $schedule) use ($today, $todayDate, $attendanceBySchedule) {
            if (!$schedule->start_time || !$schedule->end_time) {
                return null;
            }

            $start = Carbon::parse("{$todayDate} {$schedule->start_time}");
            $end = Carbon::parse("{$todayDate} {$schedule->end_time}");
            if ($end->lt($start)) {
                $end->addDay();
            }
            if ($end->lt($today)) {
                return null;
            }

            $attendance = $attendanceBySchedule->get($schedule->id);
            $schedule->setAttribute('upcoming_start_display', $start->format('g:i A'));
            $schedule->setAttribute('upcoming_end_display', $end->format('g:i A'));
            $schedule->setAttribute('upcoming_status', $today->between($start, $end, true) ? 'In progress' : 'Upcoming');
            $schedule->setAttribute('attendance_status', $attendance?->status ?? 'waiting');

            return $schedule;
        })->filter()->values();

        return view('dashboard', compact(
            'buildings',
            'rooms',
            'countRoom',
            'occupiedRooms',
            'facultyCount',
            'upcomingClasses',
            'fullName',
            'roleName',
            'currentUser',
            'currentCollegeName'
        ));
    }
}
