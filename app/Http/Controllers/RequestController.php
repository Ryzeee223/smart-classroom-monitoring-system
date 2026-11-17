<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Report;
use App\Models\Request as RequestModel;
use App\Models\Schedule;
use App\Models\users;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;

class RequestController extends Controller
{
    /**
     * Display a listing of requests (for admin/approval view).
     */
    public function index()
    {
        $currentUserId = session('user_id');
        $currentUser = \App\Models\users::find($currentUserId);

        $userRole = $currentUser ? (int) $currentUser->role : (int) (session('user_role') ?? 0);
        $userCollegeId = $currentUser ? (int) $currentUser->college_id : (int) (session('college_id') ?? 0);

        if (in_array($userRole, [2, 3], true) && $userCollegeId > 0) {
            $requests = RequestModel::with('user')
                ->whereHas('user', function ($q) use ($userCollegeId) {
                    $q->whereIn('role', [2, 3, 4, 5])
                      ->where('college_id', '=', $userCollegeId);
                })
                ->orderByDesc('created_at')
                ->get();
        } else {
            $requests = RequestModel::with('user')->orderByDesc('created_at')->get();
        }

        return view('partials.approve', [
            'requests' => $requests,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */


public function show($id = null)
{
        $currentUser = users::find(session('user_id'));
        $userRole = (int) ($currentUser?->role ?? session('user_role', 0));
        $userCollegeId = (int) ($currentUser?->college_id ?? session('college_id', 0));

        $req = collect();
        $recent_faculty = collect();
        $pendingTemporarySchedules = collect();

        if (in_array($userRole, [2, 3], true) && $userCollegeId > 0) {
            $req = RequestModel::with('user')
                ->where('status', 'pending')
                ->whereHas('user', function ($query) use ($userCollegeId) {
                    $query->whereIn('role', [2, 3, 4, 5])
                        ->where('college_id', $userCollegeId);
                })
                ->latest()
                ->get()
                ->groupBy('user_id');

            $recent_faculty = \App\Models\users::whereIn('role', [2, 3, 4, 5])
                ->where('college_id', $userCollegeId)
                ->latest('created_at')
                ->get();
        }

        if ($userRole === 2 && $userCollegeId > 0) {
            $pendingTemporarySchedules = Schedule::with(['User', 'Program', 'course', 'room'])
                ->where('type', 'temporary')
                ->where('status', 'waiting')
                ->whereHas('User', fn ($query) => $query->where('college_id', $userCollegeId))
                ->latest()
                ->get();
        }

        return view('partials.notifications-modal', compact('req', 'recent_faculty', 'pendingTemporarySchedules'));
}

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

   
    public function storeRequest(Request $request)
    {
        if (!session('logged_in')) {
            return redirect('/');
        }

        $userId = session('user_id');
        $userRole = (int) (session('user_role') ?? 0);

        // Only roles 2,3,4,5 can submit requests
        if (!in_array($userRole, [2, 3, 4, 5], true)) {
            return redirect()->route('profile')->with('success', 'You are not allowed to submit a request.');
        }

        $validated = $request->validate([
            'letter' => 'required|string|max:255',
            'reason' => [
                'required',
                'string',
                Rule::in([
                    'Sick leave',
                    'official business leave',
                    'vacation leave',
                    'maternity leave',
                    'paternity leave',
                    'Special privilege leave',
                    'Special Leave benefit for women',
                    'Special emergency Calamity leave',
                    '10-day VAWC leave',
                    'Solo parent leave',
                    'Study leave',
                    'Adoption leave',
                    'Parental leave',
                    'other',
                ]),
            ],
        ]);

        RequestModel::create([
            'user_id'    => $userId,
            'letter'        => $validated['letter'],
            'reason'        => $validated['reason'],
            'status'        => 'pending',
            
        ]);

        return redirect()->route('profile')->with('success', 'Request submitted successfully!');
    }

   
    public function approval($id)
    {
        $requestHandle = RequestModel::findOrFail($id);
        $user = users::findOrFail($requestHandle->user_id);
        $reason = strtolower(trim($requestHandle->reason ?? ''));

        $approvedReasonStatuses = [
            'sick leave' => 'Sick leave',
            'official business leave' => 'Official Business leave',
            'vacation leave' => 'Vacation leave',
            'maternity leave' => 'Maternity leave',
            'paternity leave' => 'Paternity leave',
            'special privilege leave' => 'Special privilege leave',
            'special leave benefit for women' => 'Special Leave benefit for women',
            'special emergency calamity leave' => 'Special emergency Calamity leave',
            '10-day vawc leave' => '10-day VAWC leave',
            'solo parent leave' => 'Solo parent leave',
            'study leave' => 'Study leave',
            'adoption leave' => 'Adoption leave',
            'parental leave' => 'Parental leave',
        ];

        $userStatus = $reason === 'summer class'
            ? $user->acc_status
            : ($approvedReasonStatuses[$reason] ?? 'On leave');
        
        $requestHandle->update(['status' => 'approved']);
        if ($userStatus !== null) {
            $user->update(['acc_status' => $userStatus]);
        }

        if (Report::accountStatusIsOnLeave($userStatus)) {
            $now = Carbon::now();
            $todayDate = $now->toDateString();

            Report::query()
                ->where('user_id', $user->id)
                ->whereDate('attendance_date', '>', $todayDate)
                ->update([
                    'status' => 'on_leave',
                    'time_in' => null,
                    'time_out' => null,
                ]);

            $activeTerm = Report::activeTerm();
            if ($activeTerm) {
                $today = strtolower($now->format('l'));
                $shortToday = strtolower($now->format('D'));
                $upcomingSchedules = Schedule::with('User')
                    ->where('user_id', $user->id)
                    ->where(function ($query) {
                        $query->whereNull('type')->orWhere('type', '!=', 'temporary');
                    })
                    ->where('School_year', $activeTerm->school_year)
                    ->where('Semester', $activeTerm->semester)
                    ->where(function ($query) use ($today, $shortToday) {
                        $query->whereRaw('LOWER(day) LIKE ?', ['%' . $today . '%'])
                            ->orWhereRaw('LOWER(day) LIKE ?', ['%' . $shortToday . '%']);
                    })
                    ->whereTime('end_time', '>=', $now->format('H:i:s'))
                    ->get();

                foreach ($upcomingSchedules as $schedule) {
                    $attendance = Report::findOrCreateForSchedule($schedule, $todayDate);
                    $attendance->update([
                        'status' => 'on_leave',
                        'time_in' => null,
                        'time_out' => null,
                    ]);
                }
            }
        }

        return redirect()->route('dashboard')->with('success', 'Request Approved!');
    }

    
    public function decline($id)
    {
        $requestHandle = RequestModel::findOrFail($id);

        $requestHandle->update(['status' => 'declined']);

        return redirect()->route('dashboard')->with('success', 'Request Declined!');
    }

    public function showreason(Request $request)
    {
        $RequestRecord = RequestModel::findOrFail($request->id);
        return view('partials.approve', compact('RequestRecord'));
    }
}
