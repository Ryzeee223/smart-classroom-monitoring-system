<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class ScheduleProgramClassTest extends TestCase
{
    use RefreshDatabase;

    public function test_schedule_uses_the_selected_created_class_and_rejects_other_colleges(): void
    {
        $collegeId = DB::table('college')->insertGetId([
            'college_name' => 'Schedule Class College',
            'abbreviation' => 'SCC',
            'description' => '',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $facultyId = DB::table('users')->insertGetId([
            'first_name' => 'Jordan',
            'last_name' => 'Faculty',
            'middle_name' => '',
            'employee_ID' => 'SCHED-001',
            'email' => 'schedule-class@example.com',
            'password' => bcrypt('secret'),
            'role' => 3,
            'college_id' => $collegeId,
            'equivalent_load_credits' => 2.5,
            'Advisory_class' => 'BSIT 4C',
            'class_count' => 12,
            'acc_status' => 'Present',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $programId = DB::table('programs')->insertGetId([
            'college_id' => $collegeId,
            'program_abbr' => 'BSIT',
            'program_name' => 'Information Technology',
            'description' => '',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $programClassId = DB::table('program_classes')->insertGetId([
            'program_id' => $programId,
            'year_level' => 4,
            'section' => 'C',
            'class_count' => 34,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        DB::table('semyr')->insert([
            'semester' => '1st',
            'school_year' => '2026-2027',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $courseId = DB::table('courses')->insertGetId([
            'college_id' => $collegeId,
            'course_code' => 'SC-401',
            'course_name' => 'Schedule Class Test',
            'lecture_units' => 2,
            'lab_units' => 1,
            'units' => 3,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $buildingId = DB::table('building')->insertGetId([
            'college_id' => $collegeId,
            'bldg_name' => 'Schedule Class Building',
            'bldg_abbr' => 'SCB',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $roomId = DB::table('room')->insertGetId([
            'room_name' => 'Schedule Class Room',
            'room_type' => 'Lec',
            'status' => 'vacant',
            'bldg_id' => $buildingId,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $labRoomId = DB::table('room')->insertGetId([
            'room_name' => 'Schedule Class Lab',
            'room_type' => 'Lab',
            'status' => 'vacant',
            'bldg_id' => $buildingId,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $schedulePayload = [
            'user_id' => $facultyId,
            'program_class_id' => $programClassId,
            'Course' => $courseId,
            'Room' => $roomId,
            'Day' => ['Mon'],
            'sched_Status' => 'Regular',
            'Semester' => '1st',
            'School_year' => '2026-2027',
            'Start_time' => '08:00:00',
            'End_time' => '09:00:00',
        ];

        $this->withSession(['logged_in' => true, 'user_role' => 1])
            ->post(route('schedules.store'), $schedulePayload)
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('schedule', [
            'user_id' => $facultyId,
            'program_id' => $programId,
            'year_level' => '4',
            'section' => 'C',
            'day' => 'Mon',
        ]);

        DB::table('schedule')->insert([
            'user_id' => $facultyId,
            'program_id' => $programId,
            'room_id' => $labRoomId,
            'course_id' => $courseId,
            'year_level' => '4',
            'section' => 'C',
            'day' => 'Tue',
            'sched_Status' => 'Regular',
            'start_time' => '08:00:00',
            'end_time' => '11:00:00',
            'Semester' => '1st',
            'School_year' => '2026-2027',
            'type' => 'permanent',
            'status' => 'approved',
            'units' => 3,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->withSession([
            'logged_in' => true,
            'user_id' => $facultyId,
            'user_role' => 3,
            'college_id' => $collegeId,
        ])
            ->get(route('myschedule'))
            ->assertOk()
            ->assertSee('No. of Students')
            ->assertSee('34')
            ->assertSee('BSIT4C - 34 students')
            ->assertSee('Total FTE Load')
            ->assertSee('Lecture FTE')
            ->assertSee('Laboratory FTE')
            ->assertSee('1.00')
            ->assertSee('2.25')
            ->assertSee('5.75 units')
            ->assertSee('Includes 2.50 equivalent load credits')
            ->assertDontSee('No. of Advisees');

        DB::table('schedule')->insert([
            'user_id' => $facultyId,
            'program_id' => $programId,
            'room_id' => $roomId,
            'course_id' => $courseId,
            'year_level' => '4',
            'section' => 'C',
            'day' => 'Tue',
            'sched_Status' => 'Temporary',
            'start_time' => '10:00:00',
            'end_time' => '11:00:00',
            'Semester' => '1st',
            'School_year' => '2026-2027',
            'type' => 'temporary',
            'status' => 'approved',
            'units' => 3,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $deanId = DB::table('users')->insertGetId([
            'first_name' => 'Morgan',
            'last_name' => 'Dean',
            'middle_name' => '',
            'employee_ID' => 'SCHED-DEAN-001',
            'email' => 'schedule-dean@example.com',
            'password' => bcrypt('secret'),
            'role' => 2,
            'college_id' => $collegeId,
            'acc_status' => 'Present',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $this->withSession([
            'logged_in' => true,
            'user_id' => $deanId,
            'user_role' => 2,
            'college_id' => $collegeId,
        ])
            ->get(route('reports'))
            ->assertOk()
            ->assertSee('Schedule Class Room')
            ->assertSee('Day')
            ->assertSee('Mon')
            ->assertSee('Tue')
            ->assertSee('Scheduled User')
            ->assertSee('Jordan Faculty')
            ->assertSee('SC-401')
            ->assertSee('1.2%')
            ->assertSee('1.0 of 80.5 hours/week')
            ->assertDontSee('Type / Status');

        $otherCollegeId = DB::table('college')->insertGetId([
            'college_name' => 'Other Schedule College',
            'abbreviation' => 'OSC',
            'description' => '',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $otherProgramId = DB::table('programs')->insertGetId([
            'college_id' => $otherCollegeId,
            'program_abbr' => 'BSCS',
            'program_name' => 'Computer Science',
            'description' => '',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $otherProgramClassId = DB::table('program_classes')->insertGetId([
            'program_id' => $otherProgramId,
            'year_level' => 1,
            'section' => 'A',
            'class_count' => 20,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $schedulePayload['program_class_id'] = $otherProgramClassId;
        $this->withSession(['logged_in' => true, 'user_role' => 1])
            ->post(route('schedules.store'), $schedulePayload)
            ->assertForbidden();

        $this->assertDatabaseCount('schedule', 3);
    }
}
