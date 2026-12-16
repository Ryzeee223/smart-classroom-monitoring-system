<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Carbon\Carbon;
use App\Models\User;
use App\Models\Schedule;
use App\Models\Programs;
use App\Models\Course;
use App\Models\room;

class scheduleTester extends Seeder
{
    public function run(): void
    {
        $this->call(InitAcc::class);

        $now = Carbon::now();
        $user = User::where('employee_ID', '44-4444')->firstOrFail();
        $room = room::where('room_name', 'CC101')->firstOrFail();
        $program = Programs::where('program_abbr', 'BSIT')->firstOrFail();
        $course = Course::where('course_code', 'IT101')->firstOrFail();

        Schedule::updateOrCreate(
            [
                'user_id' => '2',
                'room_id' => '2',
                'program_id' => $program->id,
                'course_id' => $course->id,
                'year_level' => '1',
                'section' => 'A',
                'Semester' => '1st Sem',
                'School_year' => '2025-2026',
                'day' => $now->format('l'),
            ],
            [
                'sched_Status' => 'Regular',
                'start_time' => $now->toTimeString(),
                'end_time' => $now->copy()->addMinutes(5)->toTimeString(),
                'type' => 'permanent',
                'status' => 'approved',
                'units' => 3,
                'temporary_date' => null,
            ]
        );

    }
}
