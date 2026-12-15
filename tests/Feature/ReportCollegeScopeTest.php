<?php

namespace Tests\Feature;

use App\Http\Controllers\ReportController;
use App\Models\Schedule;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class ReportCollegeScopeTest extends TestCase
{
    use RefreshDatabase;

    public function test_dean_can_download_room_utilization_as_excel(): void
    {
        $collegeId = DB::table('college')->insertGetId([
            'college_name' => 'Room Utilization College',
            'abbreviation' => 'RUC',
            'description' => 'Room utilization export test',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $deanId = DB::table('users')->insertGetId([
            'first_name' => 'Room',
            'last_name' => 'Dean',
            'middle_name' => '',
            'employee_ID' => 'RU-001',
            'email' => 'room-dean@example.com',
            'password' => bcrypt('secret'),
            'role' => 2,
            'college_id' => $collegeId,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $facultyId = DB::table('users')->insertGetId([
            'first_name' => 'Load',
            'last_name' => 'Faculty',
            'middle_name' => '',
            'employee_ID' => 'RU-002',
            'email' => 'room-faculty@example.com',
            'password' => bcrypt('secret'),
            'role' => 3,
            'college_id' => $collegeId,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $buildingId = DB::table('building')->insertGetId([
            'college_id' => $collegeId,
            'bldg_name' => 'Utilization Building',
            'bldg_abbr' => 'UB',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $roomId = DB::table('room')->insertGetId([
            'room_name' => 'Utilization Room 101',
            'room_type' => 'Lecture',
            'status' => 'vacant',
            'bldg_id' => $buildingId,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $programId = DB::table('programs')->insertGetId([
            'college_id' => $collegeId,
            'program_abbr' => 'RUT',
            'program_name' => 'Room Utilization Test',
            'description' => 'Export test program',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $courseId = DB::table('courses')->insertGetId([
            'college_id' => $collegeId,
            'course_code' => 'RU101',
            'course_name' => 'Utilization Subject',
            'units' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        DB::table('semyr')->insert([
            'semester' => '1st Sem',
            'school_year' => '2026-2027',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $scheduleDetails = [
            'user_id' => $facultyId,
            'program_id' => $programId,
            'room_id' => $roomId,
            'course_id' => $courseId,
            'year_level' => '1',
            'section' => 'A',
            'sched_Status' => 'Regular',
            'type' => 'permanent',
            'status' => 'approved',
            'units' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ];
        DB::table('schedule')->insert(array_merge($scheduleDetails, [
            'day' => 'Monday',
            'start_time' => '08:00:00',
            'end_time' => '09:30:00',
            'Semester' => '1st Sem',
            'School_year' => '2026-2027',
        ]));
        DB::table('schedule')->insert(array_merge($scheduleDetails, [
            'day' => 'Tuesday',
            'start_time' => '09:30:00',
            'end_time' => '10:30:00',
            'Semester' => '2nd Sem',
            'School_year' => '2026-2027',
        ]));
        DB::table('schedule')->insert(array_merge($scheduleDetails, [
            'day' => 'Wednesday',
            'start_time' => '10:30:00',
            'end_time' => '11:30:00',
            'Semester' => '1st Sem',
            'School_year' => '2025-2026',
        ]));

        session([
            'logged_in' => true,
            'user_id' => $deanId,
            'user_role' => 2,
            'college_id' => $collegeId,
        ]);

        $response = (new ReportController())->exportRoomUtilization();
        $this->assertSame(200, $response->getStatusCode());
        $this->assertStringContainsString('room-utilization-', $response->headers->get('Content-Disposition'));
        $this->assertSame('application/vnd.ms-excel; charset=UTF-8', $response->headers->get('Content-Type'));

        ob_start();
        $response->sendContent();
        $excelContent = ob_get_clean();

        $this->assertStringContainsString('Room Utilization Report', $excelContent);
        $this->assertStringContainsString('Utilization Room 101', $excelContent);
        $this->assertStringContainsString('Utilization Subject', $excelContent);
        $this->assertStringContainsString('1.9', $excelContent);
        $this->assertStringNotContainsString('2nd Sem', $excelContent);
        $this->assertStringNotContainsString('2025-2026', $excelContent);
    }

    public function test_generate_creates_missing_past_attendance_records_for_selected_date(): void
    {
        $collegeA = DB::table('college')->insertGetId([
            'college_name' => 'College of Engineering',
            'abbreviation' => 'COE',
            'description' => 'Engineering',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $facultyId = DB::table('users')->insertGetId([
            'first_name' => 'Past',
            'last_name' => 'Faculty',
            'middle_name' => '',
            'employee_ID' => 'PF-001',
            'email' => 'pastfaculty@example.com',
            'password' => bcrypt('secret'),
            'role' => 3,
            'college_id' => $collegeA,
            'RFID_code' => 'PF001',
            'acc_status' => 'Present',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $adminId = DB::table('users')->insertGetId([
            'first_name' => 'Dean',
            'last_name' => 'User',
            'middle_name' => '',
            'employee_ID' => 'DU-001',
            'email' => 'dean@example.com',
            'password' => bcrypt('secret'),
            'role' => 2,
            'college_id' => $collegeA,
            'RFID_code' => 'DU001',
            'acc_status' => 'Present',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $programId = DB::table('programs')->insertGetId([
            'college_id' => $collegeA,
            'program_abbr' => 'BSCS',
            'program_name' => 'Bachelor of Science in Computer Science',
            'description' => 'Core program',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $roomId = DB::table('room')->insertGetId([
            'room_name' => 'Room 303',
            'room_type' => 'Lecture',
            'status' => 'vacant',
            'bldg_id' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $courseId = DB::table('courses')->insertGetId([
            'college_id' => $collegeA,
            'course_code' => 'CS201',
            'course_name' => 'Data Structures',
            'description' => 'Data structures basics',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $reportDate = Carbon::parse('2026-06-01');

        $schedule = Schedule::create([
            'user_id' => $facultyId,
            'program_id' => $programId,
            'course_id' => $courseId,
            'room_id' => $roomId,
            'year_level' => '2',
            'section' => 'A',
            'day' => $reportDate->format('l'),
            'start_time' => '08:00:00',
            'end_time' => '09:30:00',
            'Semester' => '1st Semester',
            'School_year' => '2026-2027',
        ]);

        session([
            'logged_in' => true,
            'user_role' => 2,
            'user_id' => $adminId,
            'college_id' => $collegeA,
        ]);

        $request = \Illuminate\Http\Request::create('/reports/generate', 'POST', ['date' => $reportDate->toDateString()]);
        $response = (new ReportController())->generate($request);

        $this->assertSame(200, $response->getStatusCode());
        $this->assertDatabaseHas('attendance', [
            'user_id' => $facultyId,
            'college_id' => $collegeA,
            'schedule_id' => $schedule->id,
            'attendance_date' => $reportDate->toDateString(),
        ]);
    }

    public function test_program_head_only_sees_same_college_reports(): void
    {
        $collegeA = DB::table('college')->insertGetId([
            'college_name' => 'College of Engineering',
            'abbreviation' => 'COE',
            'description' => 'Engineering',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $collegeB = DB::table('college')->insertGetId([
            'college_name' => 'College of Arts',
            'abbreviation' => 'CA',
            'description' => 'Arts',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $programHeadId = DB::table('users')->insertGetId([
            'first_name' => 'Program',
            'last_name' => 'Head',
            'middle_name' => '',
            'employee_ID' => 'PH-001',
            'email' => 'ph@example.com',
            'password' => bcrypt('secret'),
            'role' => 4,
            'college_id' => $collegeA,
            'RFID_code' => 'PH001',
            'acc_status' => 'Present',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $sameCollegeFacultyId = DB::table('users')->insertGetId([
            'first_name' => 'Same',
            'last_name' => 'Faculty',
            'middle_name' => '',
            'employee_ID' => 'SC-001',
            'email' => 'samefaculty@example.com',
            'password' => bcrypt('secret'),
            'role' => 3,
            'college_id' => $collegeA,
            'RFID_code' => 'SC001',
            'acc_status' => 'Present',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $otherCollegeFacultyId = DB::table('users')->insertGetId([
            'first_name' => 'Other',
            'last_name' => 'Faculty',
            'middle_name' => '',
            'employee_ID' => 'OC-001',
            'email' => 'otherfaculty@example.com',
            'password' => bcrypt('secret'),
            'role' => 3,
            'college_id' => $collegeB,
            'RFID_code' => 'OC001',
            'acc_status' => 'Present',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $programId = DB::table('programs')->insertGetId([
            'college_id' => $collegeA,
            'program_abbr' => 'BSCS',
            'program_name' => 'Bachelor of Science in Computer Science',
            'description' => 'Core program',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $roomId = DB::table('room')->insertGetId([
            'room_name' => 'Room 101',
            'room_type' => 'Lecture',
            'status' => 'vacant',
            'bldg_id' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $courseId = DB::table('courses')->insertGetId([
            'college_id' => $collegeA,
            'course_code' => 'CS101',
            'course_name' => 'Intro to Programming',
            'description' => 'Programming basics',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $today = Carbon::today();
        $day = $today->format('l');

        $sameCollegeSchedule = Schedule::create([
            'user_id' => $sameCollegeFacultyId,
            'program_id' => $programId,
            'course_id' => $courseId,
            'room_id' => $roomId,
            'year_level' => '2',
            'section' => 'A',
            'day' => $day,
            'start_time' => '08:00:00',
            'end_time' => '09:30:00',
            'Semester' => '1st Semester',
            'School_year' => '2026-2027',
        ]);

        $otherCollegeSchedule = Schedule::create([
            'user_id' => $otherCollegeFacultyId,
            'program_id' => $programId,
            'course_id' => $courseId,
            'room_id' => $roomId,
            'year_level' => '2',
            'section' => 'B',
            'day' => $day,
            'start_time' => '10:00:00',
            'end_time' => '11:30:00',
            'Semester' => '1st Semester',
            'School_year' => '2026-2027',
        ]);

        session([
            'logged_in' => true,
            'user_role' => 4,
            'user_id' => $programHeadId,
            'college_id' => $collegeA,
        ]);

        $view = (new ReportController())->index();

        $this->assertDatabaseHas('attendance', [
            'user_id' => $sameCollegeFacultyId,
            'college_id' => $collegeA,
            'schedule_id' => $sameCollegeSchedule->id,
        ]);

        $this->assertDatabaseMissing('attendance', [
            'user_id' => $otherCollegeFacultyId,
            'college_id' => $collegeB,
        ]);

        $facultySchedules = $view->getData()['facultySchedules'];
        $this->assertCount(1, $facultySchedules);
        $this->assertSame('Same Faculty', $facultySchedules->first()['faculty']);
    }
}
