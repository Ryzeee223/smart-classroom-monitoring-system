<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\College;
use App\Models\semyr;
use App\Models\Course;
use App\Models\Programs;
use App\Models\room;
use App\Models\ProgramClass;
use App\Models\bldg;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class InitAcc extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::transaction(function (): void {
            $adminCollege = College::updateOrCreate(
                ['abbreviation' => 'admin'],
                ['college_name' => 'Admin', 'description' => '']
            );
            $ccitCollege = College::updateOrCreate(
                ['abbreviation' => 'CCIT'],
                [
                    'college_name' => 'College of Communication and Information technology',
                    'description' => '',
                ]
            );

            bldg::updateOrCreate(
                ['bldg_abbr' => 'CCIT'],
                [
                    'college_id' => $ccitCollege->id,
                    'bldg_name' => 'College of Communication and Information Technology',
                ]
            );

            $accounts = [
                [
                    'employee_ID' => '22-03940',
                    'first_name' => 'Eron',
                    'last_name' => 'Tobia',
                    'middle_name' => 'P.',
                    'college_id' => $adminCollege->id,
                    'role' => 1,
                    'email' => 'admin@local',
                ],
                [
                    'employee_ID' => '22-2222',
                    'first_name' => 'Ashley',
                    'last_name' => 'Domenden',
                    'middle_name' => 'S.',
                    'college_id' => $ccitCollege->id,
                    'role' => 2,
                    'email' => 'dean@local',
                ],
                [
                    'employee_ID' => '44-4444',
                    'first_name' => 'Kerby',
                    'last_name' => 'Palamo',
                    'middle_name' => 'M.',
                    'college_id' => $ccitCollege->id,
                    'role' => 3,
                    'email' => 'faculty@local',
                ],
                [
                    'employee_ID' => '55-5555',
                    'first_name' => 'John',
                    'last_name' => 'Doe',
                    'middle_name' => 'M.',
                    'college_id' => $ccitCollege->id,
                    'role' => 4,
                    'email' => 'Programhead@local',
                ],
            ];

            foreach ($accounts as $account) {
                User::updateOrCreate(
                    ['employee_ID' => $account['employee_ID']],
                    [...$account, 'password' => Hash::make('admin123')]
                );
            }

            semyr::updateOrCreate(
                ['semester' => '1st Sem', 'school_year' => '2025-2026'],
                []
            );

            $course = Course::updateOrCreate(
                ['course_code' => 'IT101'],
                [
                    'college_id' => $ccitCollege->id,
                    'course_name' => 'Introduction to Programming',
                    'lecture_units' => 2,
                    'lab_units' => 1,
                    'units' => 3,
                ]
            );

            $program = Programs::updateOrCreate(
                ['program_abbr' => 'BSIT'],
                [
                    'college_id' => $ccitCollege->id,
                    'program_name' => 'Bachelor of Science in Information Technology',
                    'description' => '',
                ]
            );

            $building = bldg::where('bldg_abbr', 'CCIT')->firstOrFail();
            room::updateOrCreate(
                ['room_name' => 'CC101'],
                [
                    'room_type' => 'Lab',
                    'status' => 'vacant',
                    'bldg_id' => $building->id,
                ]
            );

            ProgramClass::updateOrCreate(
                ['program_id' => $program->id, 'year_level' => 1, 'section' => 'A'],
                ['class_count' => 42]
            );
        });
    }
}
