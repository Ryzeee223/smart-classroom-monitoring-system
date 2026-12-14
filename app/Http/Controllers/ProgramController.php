<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Programs;
use App\Models\ProgramClass;
use App\Models\User;

class ProgramController extends Controller
{
    public function index()
    {
        if (!session('logged_in')) {
            return redirect('/');
        }

        $userId = session('user_id');
        $user = User::find($userId);

        if ((int) session('user_role') === 2) {
            $programs = Programs::where('college_id', $user?->college_id ?? 0)->get();
        } else {
            $programs = Programs::all();
        }

        $assignedClasses = ProgramClass::with('program')
            ->whereIn('program_id', $programs->pluck('id'))
            ->orderBy('program_id')
            ->orderBy('year_level')
            ->orderBy('section')
            ->get();

        return view('programs', compact('programs', 'assignedClasses'));
    }

    public function store(Request $request)
    {
        if (!session('logged_in')) {
            return redirect('/');
        }

        $userId = session('user_id');
        $user = User::find($userId);

        $role = (int) session('user_role');
        if (!in_array($role, [1, 2], true)) {
            abort(403);
        }

        $request->validate([
            'program_abbr' => 'required|string|max:100|unique:programs,program_abbr',
            'program_name' => 'required|string|max:150|unique:programs,program_name',
            'description' => 'nullable|string|max:255',
            'college_id' => 'required|integer|exists:college,id',
        ]);

        $collegeId = (int) $request->input('college_id');
        if ($role === 2) {
            $collegeId = (int) ($user?->college_id ?? 0);
            if (!$collegeId) {
                abort(403, 'No assigned college for your account.');
            }
        }

        Programs::create([
            'college_id' => $collegeId,
            'program_abbr' => $request->program_abbr,
            'program_name' => $request->program_name,
            'description' => $request->description ?? '',
        ]);

        return back()->with('success', 'Program saved successfully!');
    }

    public function storeClassAssignment(Request $request)
    {
        if (!session('logged_in')) {
            return redirect('/');
        }

        $role = (int) session('user_role');
        if (!in_array($role, [1, 2], true)) {
            abort(403);
        }

        $validatedData = $request->validate([
            'program_id' => ['required', 'integer', 'exists:programs,id'],
            'year_level' => ['required', 'integer', 'in:1,2,3,4'],
            'section' => ['required', 'string', 'size:1', 'in:A,B,C,D,E,F,G,H,I,J'],
            'class_count' => ['required', 'integer', 'min:0'],
        ]);

        $program = Programs::findOrFail($validatedData['program_id']);
        if ($role === 2) {
            $user = User::find(session('user_id'));
            if (!$user?->college_id || (int) $program->college_id !== (int) $user->college_id) {
                abort(403, 'You can only assign classes to programs in your college.');
            }
        }

        ProgramClass::updateOrCreate(
            [
                'program_id' => $program->id,
                'year_level' => $validatedData['year_level'],
                'section' => $validatedData['section'],
            ],
            ['class_count' => $validatedData['class_count']]
        );

        return back()->with('success', 'Class assignment saved successfully.');
    }

    public function edit($id)
    {
        if (!session('logged_in')) {
            return redirect('/');
        }

        $program = Programs::findOrFail($id);
        return view('programs.edit', compact('program'));
    }

    public function update(Request $request, $id)
    {
        if (!session('logged_in')) {
            return redirect('/');
        }

        $program = Programs::findOrFail($id);

        $request->validate([
            'program_abbr' => 'required|string|max:100|unique:programs,program_abbr,' . $program->id,
            'program_name' => 'required|string|max:150',
            'description' => 'nullable|string|max:255',
        ]);

        $program->update([
            'program_abbr' => $request->program_abbr,
            'program_name' => $request->program_name,
            'description' => $request->description ?? '',
        ]);

        return redirect()->route('programs')->with('success', 'Program updated successfully!');
    }

    public function softDelete($id)
    {
        if (!session('logged_in')) {
            return redirect('/');
        }

        $program = Programs::findOrFail($id);
        $program->delete();

        return redirect()->route('programs')->with('success', 'Program archived successfully!');
    }
}
