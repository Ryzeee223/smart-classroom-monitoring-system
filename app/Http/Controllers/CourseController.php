<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Course;

class CourseController extends Controller
{
    public function index()
    {
        $sessionRole = (int) (session('user_role') ?? 0);
        $currentUser = \App\Models\User::find(session('user_id'));
        $currentCollegeId = (int) ($currentUser?->college_id ?? 0);

        $query = Course::query();
        if ($sessionRole === 2 && $currentCollegeId) {
            $query->where('college_id', $currentCollegeId);
        }

        $course = $query->get();

        return view('course', compact('course'));
    }

    public function store(Request $request)
    {
        $sessionRole = (int) (session('user_role') ?? 0);
        $currentUser = \App\Models\User::find(session('user_id'));

        if (!in_array($sessionRole, [1, 2], true)) {
            abort(403);
        }

        $request->validate([
            'college_id' => 'required|integer|exists:college,id',
            'course_code' => 'required|string|max:100|unique:courses,course_code',
            'lecture_units' => ['required', 'integer', 'min:0'],
            'lab_units' => ['required', 'integer', 'min:0'],
            'course_name' => 'required|string|max:150|unique:courses,course_name',
        ]);

        $lectureUnits = (int) $request->input('lecture_units');
        $labUnits = (int) $request->input('lab_units');
        if ($lectureUnits + $labUnits < 1) {
            return back()->withErrors([
                'lecture_units' => 'Lecture and lab units must total at least 1 FTE unit.',
            ])->withInput();
        }

        $collegeId = (int) $request->input('college_id');

        // Prevent forging: the Dean can only store inside their assigned college.
        if ($sessionRole === 2) {
            $collegeId = (int) ($currentUser?->college_id ?? 0);
            if (!$collegeId) {
                abort(403, 'No assigned college for your account.');
            }
        }

        Course::create([
            'college_id' => $collegeId,
            'course_code' => $request->course_code,
            'course_name' => $request->course_name,
            'lecture_units' => $lectureUnits,
            'lab_units' => $labUnits,
        ]);

        return redirect()->route('course')->with('success', 'Course created successfully.');
    }

    public function edit($id)
    {
        if (!session('logged_in')) {
            return redirect('/');
        }
        $course = Course::findOrFail($id);
        return view('courses.edit', compact('course'));
    }

    public function update(Request $request, $id)
    {
        if (!session('logged_in')) {
            return redirect('/');
        }

        $validatedData = $request->validate([
            'college_id' => 'required|integer|exists:college,id',
            'course_code' => 'required|string|max:100|unique:courses,course_code,' . $id,
            'lecture_units' => ['nullable', 'integer', 'min:0', 'required_with:lab_units'],
            'lab_units' => ['nullable', 'integer', 'min:0', 'required_with:lecture_units'],
            'course_name' => 'required|string|max:150',
            'description' => 'nullable|string',
        ]);

        $course = Course::findOrFail($id);
        // Prevent forging: keep college_id as the logged-in Dean's assigned college.
        $collegeId = (int) $request->input('college_id');
        $sessionRole = (int) (session('user_role') ?? 0);
        $currentUser = \App\Models\User::find(session('user_id'));
        if ($sessionRole === 2) {
            $collegeId = (int) ($currentUser?->college_id ?? 0);
            if (!$collegeId) {
                abort(403, 'No assigned college for your account.');
            }
        }

        $courseData = [
            'college_id' => $collegeId,
            'course_code' => $validatedData['course_code'],
            'course_name' => $validatedData['course_name'],
            'description' => $request->description ?? '',
        ];

        if ($request->filled('lecture_units') || $request->filled('lab_units')) {
            $lectureUnits = (int) $validatedData['lecture_units'];
            $labUnits = (int) $validatedData['lab_units'];
            if ($lectureUnits + $labUnits < 1) {
                return back()->withErrors([
                    'lecture_units' => 'Lecture and lab units must total at least 1 FTE unit.',
                ])->withInput();
            }

            $courseData['lecture_units'] = $lectureUnits;
            $courseData['lab_units'] = $labUnits;
        }

        $course->update($courseData);

        return redirect()->route('course')->with('success', 'Course updated successfully!');
    }

    public function softDelete($id)
    {
        if (!session('logged_in')) {
            return redirect('/');
        }

        Course::findOrFail($id)->delete();

        return back()->with('success', 'Course archived successfully!');
    }
}
