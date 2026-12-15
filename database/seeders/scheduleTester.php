<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

use Carbon\Carbon;
use App\Models\Schedule;

class scheduleTester extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $now = Carbon::now();
        $timenow = $now->toTimeString();
        $endtime = $now->copy()->addMinutes(1)->toTimeString(); //adjust the minute to make it longer
        Schedule::create([
            'user_id' => 2, //change me depending on the user
            'room_id' => 1,
            'program_id' => 1,
            'course_id' => 1,

            'year_level' => '1',
            'section' => 'A',
            'Semester' => '1st Sem', //change me if you want to test different semesters
            // always use: midyear,1st Sem,2nd Sem 
            'School_year' => '2025-2026',
            'sched_Status' => 'Regular',
            'day' => $now->format('l'),
            'start_time' => $timenow, 
            'end_time' => $endtime,
            'type' => 'Permanent',   
            'status' => 'approved',
            'units' => 3,
            'temporary_date' => null, // Set to null for regular schedules
        ]);

    }
}
