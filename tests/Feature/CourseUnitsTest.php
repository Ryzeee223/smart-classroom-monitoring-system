<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class CourseUnitsTest extends TestCase
{
    use RefreshDatabase;

    public function test_course_lecture_and_lab_units_are_saved_and_summed_as_fte(): void
    {
        $collegeId = DB::table('college')->insertGetId([
            'college_name' => 'Course Units College',
            'abbreviation' => 'CUC',
            'description' => '',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->withSession(['user_role' => 1])
            ->post(route('course.store'), [
                'college_id' => $collegeId,
                'course_code' => 'CU-101',
                'course_name' => 'Course Units Test',
                'lecture_units' => 3,
                'lab_units' => 2,
            ])
            ->assertSessionHasNoErrors();

        $courseId = DB::table('courses')->where('course_code', 'CU-101')->value('id');
        $this->assertDatabaseHas('courses', [
            'id' => $courseId,
            'lecture_units' => 3,
            'lab_units' => 2,
            'units' => 5,
        ]);

        $this->withSession(['logged_in' => true, 'user_role' => 1])
            ->put(route('course.update', $courseId), [
                'college_id' => $collegeId,
                'course_code' => 'CU-101',
                'course_name' => 'Course Units Test',
                'lecture_units' => 4,
                'lab_units' => 1,
                'description' => '',
            ])
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('courses', [
            'id' => $courseId,
            'lecture_units' => 4,
            'lab_units' => 1,
            'units' => 5,
        ]);
    }
}
