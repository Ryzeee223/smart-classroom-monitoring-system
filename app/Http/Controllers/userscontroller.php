<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\college;
use Illuminate\Http\Request;

class userscontroller extends Controller
{
    public function edit($id)
    {
        $user = User::findOrFail($id);

        // Fill dropdown from college table (hide the first-created college: id=1)
        $colleges = college::query()->select(['id', 'college_name', 'abbreviation'])->where('id', '!=', 1)->get();

        return view('users.edit', compact('user', 'colleges'));
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);
        $isDeanEditingSelf = (int) (session('user_role') ?? 0) === 2
            && (int) (session('user_id') ?? 0) === (int) $user->id
            && (int) $user->role === 2;

        $request->validate([
            'first_name' => 'required|string|max:100',
            'middle_name' => 'nullable|string|max:100',
            'last_name' => 'required|string|max:100',
            'employee_ID' => 'required|string|max:255|unique:users,employee_ID,' . $id,
            'role' => 'required|integer|in:2,3,4',
            'acc_status' => 'nullable|string',
            'Advisory_class' => 'nullable|string',
            'class_count' => 'nullable|integer',
            'Academic_rank' => 'nullable|string|max:100',
            'educational_attainment' => 'nullable|string|max:150',
            'scholarship' => 'nullable|string|max:150',
        ]);

        $user->update([
            'first_name' => $request->first_name,
            'middle_name' => $request->middle_name,
            'last_name' => $request->last_name,
            'employee_ID' => $request->employee_ID,
            'role' => $isDeanEditingSelf ? $user->role : $request->role,
            'acc_status' => $request->acc_status,
            'Advisory_class' => $request->Advisory_class,
            'class_count' => $request->class_count,
            'Academic_rank' => $request->Academic_rank,
            'educational_attainment' => $request->educational_attainment,
            'scholarship' => $request->scholarship,
        ]);

        return redirect()->route('users.index')->with('success', 'User updated successfully!');
    }
    public function softDelete($id)
    {
        if (!session('logged_in')) {
            return redirect('/');
        }

        if ((int) (session('user_id') ?? 0) === (int) $id) {
            return back()->withErrors(['account' => 'You cannot archive your own account.']);
        }

        User::findOrFail($id)->delete();
    
        return back()->with('success', 'User archived successfully!');
    }

    public function index(){
        
    }
}
