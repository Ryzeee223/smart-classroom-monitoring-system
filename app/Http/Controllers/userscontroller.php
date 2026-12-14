<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\college;
use App\Models\ProgramClass;
use Illuminate\Http\Request;

class userscontroller extends Controller
{
    public function edit($id)
    {
        $user = User::findOrFail($id);

        // Fill dropdown from college table (hide the first-created college: id=1)
        $colleges = college::query()->select(['id', 'college_name', 'abbreviation'])->where('id', '!=', 1)->get();
        $advisoryClasses = ProgramClass::with('program')
            ->whereHas('program', fn ($query) => $query->where('college_id', $user->college_id))
            ->orderBy('program_id')
            ->orderBy('year_level')
            ->orderBy('section')
            ->get();

        return view('users.edit', compact('user', 'colleges', 'advisoryClasses'));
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
            'advisory_class_id_1' => ['nullable', 'integer', 'exists:program_classes,id'],
            'advisory_class_id_2' => ['nullable', 'integer', 'exists:program_classes,id'],
            'advisory_class_id_3' => ['nullable', 'integer', 'exists:program_classes,id'],
            'Academic_rank' => 'nullable|string|max:100',
            'educational_attainment' => 'nullable|string|max:150',
            'scholarship' => 'nullable|string|max:150',
            'tutorial_class' => 'nullable|string|max:150',
            'designation' => 'nullable|string|max:150',
            'advisory_student_organization' => 'nullable|string|max:150',
            'employment_status' => 'nullable|string|max:100',
            'equivalent_load_credits' => 'nullable|numeric|min:0|max:9999.99',
        ]);

        $advisoryFields = [
            'advisory_class_id_1' => 'Advisory_class',
            'advisory_class_id_2' => 'Advisory_class_2',
            'advisory_class_id_3' => 'Advisory_class_3',
        ];
        $advisoryClassValues = [];

        foreach ($advisoryFields as $inputName => $columnName) {
            $advisoryClassValues[$columnName] = null;
            if ($request->filled($inputName)) {
                $advisoryClass = ProgramClass::with('program')->findOrFail($request->input($inputName));
                if (!$advisoryClass->program || (int) $advisoryClass->program->college_id !== (int) $user->college_id) {
                    abort(403, "You can only assign an advisory class from the user's college.");
                }

                $advisoryClassValues[$columnName] = $advisoryClass->program->program_abbr
                    . $advisoryClass->year_level
                    . $advisoryClass->section;
            }
        }

        $user->update(array_merge([
            'first_name' => $request->first_name,
            'middle_name' => $request->middle_name,
            'last_name' => $request->last_name,
            'employee_ID' => $request->employee_ID,
            'role' => $isDeanEditingSelf ? $user->role : $request->role,
            'acc_status' => $request->acc_status,
            'Academic_rank' => $request->Academic_rank,
            'educational_attainment' => $request->educational_attainment,
            'scholarship' => $request->scholarship,
            'tutorial_class' => $request->tutorial_class,
            'designation' => $request->designation,
            'advisory_student_organization' => $request->advisory_student_organization,
            'employment_status' => $request->employment_status,
            'equivalent_load_credits' => $request->equivalent_load_credits,
        ], $advisoryClassValues));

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
