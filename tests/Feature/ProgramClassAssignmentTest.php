<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class ProgramClassAssignmentTest extends TestCase
{
    use RefreshDatabase;

    public function test_class_assignment_saves_and_updates_count_for_program_year_and_section(): void
    {
        $collegeId = DB::table('college')->insertGetId([
            'college_name' => 'Class Assignment College',
            'abbreviation' => 'CAC',
            'description' => '',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $programId = DB::table('programs')->insertGetId([
            'college_id' => $collegeId,
            'program_abbr' => 'BSCA',
            'program_name' => 'Bachelor of Class Assignments',
            'description' => '',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $session = $this->withSession(['logged_in' => true, 'user_role' => 1]);
        $session->post(route('programs.classes.store'), [
            'program_id' => $programId,
            'year_level' => 2,
            'section' => 'B',
            'class_count' => 34,
        ])->assertSessionHasNoErrors();

        $this->assertDatabaseHas('program_classes', [
            'program_id' => $programId,
            'year_level' => 2,
            'section' => 'B',
            'class_count' => 34,
        ]);

        $session->post(route('programs.classes.store'), [
            'program_id' => $programId,
            'year_level' => 2,
            'section' => 'B',
            'class_count' => 37,
        ])->assertSessionHasNoErrors();

        $this->assertDatabaseCount('program_classes', 1);
        $this->assertDatabaseHas('program_classes', [
            'program_id' => $programId,
            'year_level' => 2,
            'section' => 'B',
            'class_count' => 37,
        ]);
    }
}
