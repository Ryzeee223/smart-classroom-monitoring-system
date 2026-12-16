<?php

namespace Tests\Feature;

use App\Models\Schedule;
use App\Models\Report;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class AttendanceRoomScanTest extends TestCase
{
    use RefreshDatabase;

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    public function test_public_request_generates_waiting_attendance_without_a_login_session(): void
    {
        $now = Carbon::parse('2026-10-03 10:00:00');
        Carbon::setTestNow($now);

        $collegeId = DB::table('college')->insertGetId([
            'college_name' => 'College of Engineering',
            'abbreviation' => 'COE',
            'description' => 'Engineering',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $userId = DB::table('users')->insertGetId([
            'first_name' => 'Attendance',
            'last_name' => 'Faculty',
            'middle_name' => '',
            'employee_ID' => 'AT-101',
            'email' => 'attendancefaculty@example.com',
            'password' => bcrypt('secret'),
            'role' => 3,
            'college_id' => $collegeId,
            'RFID_code' => 'CD34EF56',
            'acc_status' => 'Present',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $programId = DB::table('programs')->insertGetId([
            'college_id' => $collegeId,
            'program_abbr' => 'BSCS',
            'program_name' => 'Bachelor of Science in Computer Science',
            'description' => 'Core program',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $roomId = DB::table('room')->insertGetId([
            'room_name' => 'CC102',
            'room_type' => 'Lecture',
            'status' => 'vacant',
            'bldg_id' => 1,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $courseId = DB::table('courses')->insertGetId([
            'college_id' => $collegeId,
            'course_code' => 'CS101',
            'course_name' => 'Intro to Programming',
            'description' => 'Programming basics',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $schedule = Schedule::create([
            'user_id' => $userId,
            'program_id' => $programId,
            'course_id' => $courseId,
            'room_id' => $roomId,
            'year_level' => '2',
            'section' => 'A',
            'day' => $now->format('l'),
            'start_time' => '09:40:00',
            'end_time' => '12:00:00',
            'Semester' => '1st Semester',
            'School_year' => '2026-2027',
        ]);

        DB::table('semyr')->insert([
            'semester' => '1st Semester',
            'school_year' => '2026-2027',
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        $previousTermSchedule = $schedule->replicate();
        $previousTermSchedule->section = 'B';
        $previousTermSchedule->School_year = '2025-2026';
        $previousTermSchedule->save();

        $this->get('/')->assertOk();
        $this->get('/')->assertOk();
        Report::syncForSchedule($schedule, $now->toDateString(), $now);
        Report::syncForSchedule($schedule, $now->toDateString(), $now);

        $this->assertDatabaseHas('attendance', [
            'user_id' => $userId,
            'schedule_id' => $schedule->id,
            'attendance_date' => $now->toDateString(),
            'status' => 'waiting',
        ]);
        $this->assertDatabaseCount('attendance', 1);
        $this->assertDatabaseHas('room', [
            'id' => $roomId,
            'status' => 'vacant',
        ]);
        $this->getJson('/api/live-classrooms')
            ->assertOk()
            ->assertJsonPath('rooms.0.status', 'vacant');

        Carbon::setTestNow();
    }

    public function test_dashboard_building_tabs_update_the_active_selection_state(): void
    {
        $this->get('/dashboard')
            ->assertOk()
            ->assertSee("classList.toggle('active', isActive)")
            ->assertSee("setActiveBuildingButton(this)");
    }

    public function test_room_validation_and_thirty_minute_early_check_in_grace(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-10-03 10:00:00', 'Asia/Manila'));

        $collegeId = DB::table('college')->insertGetId([
            'college_name' => 'College of Engineering',
            'abbreviation' => 'COE',
            'description' => 'Engineering',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $userId = DB::table('users')->insertGetId([
            'first_name' => 'Room',
            'last_name' => 'Faculty',
            'middle_name' => '',
            'employee_ID' => 'RF-101',
            'email' => 'roomfaculty@example.com',
            'password' => bcrypt('secret'),
            'role' => 3,
            'college_id' => $collegeId,
            'RFID_code' => 'AB12CD34',
            'acc_status' => 'Present',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $programId = DB::table('programs')->insertGetId([
            'college_id' => $collegeId,
            'program_abbr' => 'BSCS',
            'program_name' => 'Bachelor of Science in Computer Science',
            'description' => 'Core program',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $roomId = DB::table('room')->insertGetId([
            'room_name' => 'CC102',
            'room_type' => 'Lecture',
            'status' => 'vacant',
            'bldg_id' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        DB::table('room')->insert([
            'room_name' => 'CC101',
            'room_type' => 'Lecture',
            'status' => 'vacant',
            'bldg_id' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $courseId = DB::table('courses')->insertGetId([
            'college_id' => $collegeId,
            'course_code' => 'CS101',
            'course_name' => 'Intro to Programming',
            'description' => 'Programming basics',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $today = Carbon::today();
        $day = $today->format('l');
        $end = $today->copy()->setTime(12, 0);

        $schedule = Schedule::create([
            'user_id' => $userId,
            'program_id' => $programId,
            'course_id' => $courseId,
            'room_id' => $roomId,
            'year_level' => '2',
            'section' => 'A',
            'day' => $day,
            'start_time' => $today->copy()->setTime(9, 40)->format('H:i:s'),
            'end_time' => $end->format('H:i:s'),
            'Semester' => '1st Semester',
            'School_year' => '2026-2027',
        ]);

        DB::table('semyr')->insert([
            'semester' => '1st Semester',
            'school_year' => '2026-2027',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $upcomingSchedule = $schedule->replicate();
        $upcomingSchedule->room_id = DB::table('room')->where('room_name', 'CC101')->value('id');
        $upcomingSchedule->section = 'B';
        $upcomingSchedule->start_time = '11:00:00';
        $upcomingSchedule->end_time = '12:00:00';
        $upcomingSchedule->save();

        $this->get('/api/live-classrooms?room=CC101')
            ->assertOk()
            ->assertContent('Faculty: Room Faculty|Course: CS101|Time: 11:00 AM-12:00 PM|Attend: Waiting|Room: CC101');
        $this->getJson('/api/live-classrooms')
            ->assertOk()
            ->assertJsonFragment([
                'attendance_status' => 'waiting',
                'course_code' => 'CS101',
            ]);

        $response = $this->postJson('/api/attendance-scan', [
            'uid' => 'AB12CD34',
            'room' => 'CC101',
        ]);

        $response->assertStatus(200)
            ->assertJsonPath('status', 'denied')
            ->assertJsonPath('message', 'This RFID card is not assigned to the scheduled room.');

        $this->assertDatabaseHas('attendance', [
            'user_id' => $userId,
            'schedule_id' => $schedule->id,
            'time_in' => null,
            'time_out' => null,
        ]);
        $this->assertDatabaseHas('room', [
            'id' => $roomId,
            'status' => 'vacant',
        ]);

        $schedule->update(['start_time' => '10:31:00']);

        $this->postJson('/api/attendance-scan', [
            'uid' => 'AB12CD34',
            'room' => 'CC102',
        ])->assertStatus(200)
            ->assertJsonPath('status', 'denied')
            ->assertJsonPath('message', 'No active schedule');

        Carbon::setTestNow(Carbon::parse('2026-10-03 10:01:00', 'Asia/Manila'));
        $this->postJson('/api/attendance-scan', [
            'uid' => 'AB12CD34',
            'room' => 'CC102',
        ])->assertOk()
            ->assertJsonPath('status', 'accepted')
            ->assertJsonPath('time_in', '10:01:00')
            ->assertJsonPath('attendance_status', 'ongoing');

        $this->assertDatabaseHas('attendance', [
            'user_id' => $userId,
            'time_in' => '10:01:00',
            'time_out' => null,
            'status' => 'ongoing',
        ]);
        $this->assertDatabaseHas('room', [
            'id' => $roomId,
            'status' => 'occupied',
        ]);

        $this->postJson('/api/attendance-scan', [
            'uid' => 'AB12CD34',
            'room' => 'CC102',
        ])->assertOk()
            ->assertJsonPath('status', 'ignored');

        $this->assertDatabaseCount('attendance', 1);

        $unrelatedSchedule = $schedule->replicate();
        $unrelatedSchedule->section = 'Z';
        $unrelatedSchedule->day = 'Monday';
        $unrelatedSchedule->save();
        Report::create([
            'user_id' => $userId,
            'college_id' => $collegeId,
            'schedule_id' => $unrelatedSchedule->id,
            'room_id' => $roomId,
            'day' => 'Monday',
            'time_in' => null,
            'time_out' => null,
            'attendance_date' => $now->toDateString(),
            'status' => 'waiting',
        ]);

        $ongoingSchedule = $schedule->replicate();
        $ongoingSchedule->section = 'Y';
        $ongoingSchedule->day = 'Monday';
        $ongoingSchedule->start_time = '11:00:00';
        $ongoingSchedule->save();
        Report::create([
            'user_id' => $userId,
            'college_id' => $collegeId,
            'schedule_id' => $ongoingSchedule->id,
            'room_id' => $roomId,
            'day' => 'Monday',
            'time_in' => '10:01:00',
            'time_out' => null,
            'attendance_date' => $now->toDateString(),
            'status' => 'ongoing',
        ]);

        $this->withSession(['user_id' => $userId])
            ->getJson('/dashboard/attendance')
            ->assertOk()
            ->assertJsonCount(2, 'attendance')
            ->assertJsonPath('attendance.1.time_in', '10:01:00')
            ->assertJsonPath('attendance.1.status', 'ongoing');
    }

    public function test_attendance_scan_checks_out_after_the_local_schedule_end_time(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-10-03 14:20:00', 'Asia/Manila'));
        $now = Carbon::now('Asia/Manila');

        $collegeId = DB::table('college')->insertGetId([
            'college_name' => 'College of Engineering',
            'abbreviation' => 'COE',
            'description' => 'Engineering',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $userId = DB::table('users')->insertGetId([
            'first_name' => 'Checkout',
            'last_name' => 'Faculty',
            'middle_name' => '',
            'employee_ID' => 'CO-101',
            'email' => 'checkoutfaculty@example.com',
            'password' => bcrypt('secret'),
            'role' => 3,
            'college_id' => $collegeId,
            'RFID_code' => 'EF56GH78',
            'acc_status' => 'Attended',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $programId = DB::table('programs')->insertGetId([
            'college_id' => $collegeId,
            'program_abbr' => 'BSCS',
            'program_name' => 'Bachelor of Science in Computer Science',
            'description' => 'Core program',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $roomId = DB::table('room')->insertGetId([
            'room_name' => 'CC103',
            'room_type' => 'Lecture',
            'status' => 'vacant',
            'bldg_id' => 1,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $courseId = DB::table('courses')->insertGetId([
            'college_id' => $collegeId,
            'course_code' => 'CS102',
            'course_name' => 'Data Structures',
            'description' => 'Data structures',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $schedule = Schedule::create([
            'user_id' => $userId,
            'program_id' => $programId,
            'course_id' => $courseId,
            'room_id' => $roomId,
            'year_level' => '2',
            'section' => 'A',
            'day' => $now->format('l'),
            'start_time' => '14:00:00',
            'end_time' => '15:00:00',
            'Semester' => '1st Semester',
            'School_year' => '2026-2027',
        ]);

        DB::table('semyr')->insert([
            'semester' => '1st Semester',
            'school_year' => '2026-2027',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $this->postJson('/api/attendance-scan', [
            'uid' => 'EF56GH78',
            'room' => 'CC103',
        ])->assertOk()
            ->assertJsonPath('status', 'accepted')
            ->assertJsonPath('time_in', '14:20:00')
            ->assertJsonPath('attendance_status', 'ongoing');

        $this->assertDatabaseHas('attendance', [
            'user_id' => $userId,
            'schedule_id' => $schedule->id,
            'time_in' => '14:20:00',
            'time_out' => null,
            'status' => 'ongoing',
        ]);
        $this->assertDatabaseHas('users', [
            'id' => $userId,
            'acc_status' => 'Attended',
        ]);

        $attendance = Report::where('schedule_id', $schedule->id)
            ->whereDate('attendance_date', $now->toDateString())
            ->firstOrFail();
        $attendance->update(['status' => 'absent']);

        $this->get('/api/live-classrooms?room=CC103')
            ->assertOk()
            ->assertSeeText('Course: No class');

        $attendance->update(['status' => 'ongoing']);

        $noShowSchedule = $schedule->replicate();
        $noShowSchedule->section = 'B';
        $noShowSchedule->save();

        Report::syncForSchedule(
            $noShowSchedule,
            $now->toDateString(),
            Carbon::parse('2026-10-03 15:02:59', 'Asia/Manila')
        );

        $this->assertDatabaseHas('attendance', [
            'user_id' => $userId,
            'schedule_id' => $noShowSchedule->id,
            'time_in' => null,
            'time_out' => null,
            'status' => 'waiting',
        ]);

        Report::syncForSchedule(
            $noShowSchedule,
            $now->toDateString(),
            Carbon::parse('2026-10-03 15:03:00', 'Asia/Manila')
        );

        $this->assertDatabaseHas('attendance', [
            'user_id' => $userId,
            'schedule_id' => $noShowSchedule->id,
            'time_in' => null,
            'time_out' => null,
            'status' => 'absent',
        ]);
        Report::syncForSchedule(
            $noShowSchedule,
            $now->toDateString(),
            Carbon::parse('2026-10-03 15:02:59', 'Asia/Manila')
        );
        $this->assertDatabaseHas('attendance', [
            'user_id' => $userId,
            'schedule_id' => $noShowSchedule->id,
            'time_in' => null,
            'time_out' => null,
            'status' => 'absent',
        ]);
        $this->assertDatabaseHas('users', [
            'id' => $userId,
            'acc_status' => 'Attended',
        ]);

        Report::create([
            'user_id' => $userId,
            'college_id' => $collegeId,
            'schedule_id' => $noShowSchedule->id,
            'room_id' => $roomId,
            'day' => $now->format('l'),
            'time_in' => '14:00:00',
            'time_out' => null,
            'attendance_date' => $now->copy()->subDay()->toDateString(),
            'status' => 'ongoing',
        ]);

        Carbon::setTestNow(Carbon::parse('2026-10-03 15:02:59', 'Asia/Manila'));
        $this->postJson('/api/attendance-scan', [
            'uid' => 'EF56GH78',
            'room' => 'CC103',
        ])->assertOk()
            ->assertJsonPath('status', 'accepted')
            ->assertJsonPath('time_in', '14:20:00')
            ->assertJsonPath('time_out', '15:02:59')
            ->assertJsonPath('attendance_status', 'attended');

        $this->assertDatabaseHas('attendance', [
            'user_id' => $userId,
            'schedule_id' => $schedule->id,
            'time_in' => '14:20:00',
            'time_out' => '15:02:59',
            'status' => 'attended',
        ]);
        $this->assertDatabaseHas('users', [
            'id' => $userId,
            'acc_status' => 'Attended',
        ]);
        $this->assertDatabaseHas('room', [
            'id' => $roomId,
            'status' => 'vacant',
        ]);
        $this->get('/api/live-classrooms?room=CC103')
            ->assertOk()
            ->assertSeeText('Faculty: Checkout Faculty')
            ->assertSeeText('Attend: Attended')
            ->assertHeader('Cache-Control', 'no-store, private, max-age=0');

        $missedCheckout = Report::where('schedule_id', $noShowSchedule->id)
            ->whereDate('attendance_date', $now->toDateString())
            ->firstOrFail();
        $missedCheckout->update([
            'time_in' => '14:20:00',
            'time_out' => null,
            'status' => 'ongoing',
        ]);

        Report::syncForSchedule(
            $noShowSchedule,
            $now->toDateString(),
            Carbon::parse('2026-10-03 15:03:00', 'Asia/Manila')
        );

        $this->assertDatabaseHas('attendance', [
            'id' => $missedCheckout->id,
            'time_out' => null,
            'status' => 'overtime',
        ]);
        $this->assertDatabaseHas('room', [
            'id' => $roomId,
            'status' => 'vacant',
        ]);
        $this->get('/api/live-classrooms?room=CC103')
            ->assertOk()
            ->assertSeeText('Course: CS102')
            ->assertSeeText('Attend: Overtime');

        Carbon::setTestNow(Carbon::parse('2026-10-03 15:00:00', 'Asia/Manila'));
        $this->get('/api/live-classrooms?room=CC103')
            ->assertOk()
            ->assertContent('Faculty: -|Course: No class|Time: -|Attend: -|Room: CC103');

        Carbon::setTestNow(Carbon::parse('2026-10-03 15:05:00', 'Asia/Manila'));
        $this->get('/api/live-classrooms?room=CC103')
            ->assertOk()
            ->assertContent('Faculty: -|Course: No class|Time: -|Attend: -|Room: CC103');

        Report::syncForSchedule(
            $noShowSchedule,
            $now->toDateString(),
            Carbon::parse('2026-10-03 15:02:59', 'Asia/Manila')
        );
        $this->assertDatabaseHas('attendance', [
            'id' => $missedCheckout->id,
            'time_out' => null,
            'status' => 'overtime',
        ]);

        Carbon::setTestNow(Carbon::parse('2026-10-03 15:04:00', 'Asia/Manila'));
        $this->postJson('/api/attendance-scan', [
            'uid' => 'EF56GH78',
            'room' => 'CC103',
        ])->assertOk()
            ->assertJsonPath('status', 'accepted')
            ->assertJsonPath('time_out', '15:04:00')
            ->assertJsonPath('attendance_status', 'overtime');

        $this->assertDatabaseHas('attendance', [
            'id' => $missedCheckout->id,
            'time_out' => '15:04:00',
            'status' => 'overtime',
        ]);
        $this->assertDatabaseHas('room', [
            'id' => $roomId,
            'status' => 'vacant',
        ]);

        Report::where('schedule_id', $schedule->id)
            ->whereDate('attendance_date', $now->toDateString())
            ->update([
                'time_in' => '14:20:00',
                'time_out' => null,
                'status' => 'ongoing',
            ]);

        Carbon::setTestNow(Carbon::parse('2026-10-03 14:29:00', 'Asia/Manila'));
        $this->postJson('/api/attendance-scan', [
            'uid' => 'EF56GH78',
            'room' => 'CC103',
        ])->assertOk()
            ->assertJsonPath('status', 'ignored')
            ->assertJsonPath('attendance_status', 'ongoing');

        Carbon::setTestNow(Carbon::parse('2026-10-03 14:30:00', 'Asia/Manila'));
        $this->postJson('/api/attendance-scan', [
            'uid' => 'EF56GH78',
            'room' => 'CC103',
        ])->assertOk()
            ->assertJsonPath('status', 'accepted')
            ->assertJsonPath('time_out', '14:30:00')
            ->assertJsonPath('attendance_status', 'early_ended');

        $earlyEndedAttendance = Report::where('schedule_id', $schedule->id)
            ->whereDate('attendance_date', $now->toDateString())
            ->firstOrFail();
        Report::syncForSchedule(
            $schedule,
            $now->toDateString(),
            Carbon::parse('2026-10-03 14:45:00', 'Asia/Manila')
        );
        $this->assertDatabaseHas('attendance', [
            'id' => $earlyEndedAttendance->id,
            'time_out' => '14:30:00',
            'status' => 'early_ended',
        ]);
    }
}
