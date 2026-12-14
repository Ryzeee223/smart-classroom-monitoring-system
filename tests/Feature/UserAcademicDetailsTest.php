<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class UserAcademicDetailsTest extends TestCase
{
    use RefreshDatabase;

    public function test_profile_displays_saved_details_in_the_second_row(): void
    {
        $collegeId = DB::table('college')->insertGetId([
            'college_name' => 'Profile Details College',
            'abbreviation' => 'PDC',
            'description' => '',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $userId = DB::table('users')->insertGetId([
            'first_name' => 'Casey',
            'last_name' => 'Faculty',
            'middle_name' => '',
            'employee_ID' => 'PD-001',
            'email' => 'profile-details@example.com',
            'password' => bcrypt('secret'),
            'role' => 3,
            'college_id' => $collegeId,
            'Academic_rank' => 'Assistant Professor',
            'educational_attainment' => 'Doctor of Philosophy',
            'Advisory_class' => 'BSIT 1A',
            'class_count' => 137,
            'scholarship' => 'Faculty Development Grant',
            'acc_status' => 'Present',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->withSession([
            'logged_in' => true,
            'user_id' => $userId,
            'user_role' => 3,
            'college_id' => $collegeId,
        ])
            ->get(route('profile'))
            ->assertOk()
            ->assertSee('Assistant Professor')
            ->assertSee('Doctor of Philosophy')
            ->assertSee('BSIT 1A')
            ->assertSee('137')
            ->assertSee('Faculty Development Grant');
    }

    public function test_dean_can_edit_their_own_account_without_changing_their_role(): void
    {
        $collegeId = DB::table('college')->insertGetId([
            'college_name' => 'Dean Self Edit College',
            'abbreviation' => 'DSEC',
            'description' => '',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $deanId = DB::table('users')->insertGetId([
            'first_name' => 'Morgan',
            'last_name' => 'Dean',
            'middle_name' => '',
            'employee_ID' => 'DEAN-001',
            'email' => 'dean-self-edit@example.com',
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
            ->get(route('users.index'))
            ->assertOk()
            ->assertSee('Morgan Dean')
            ->assertSee('editUserModal' . $deanId);

        $this->withSession([
            'logged_in' => true,
            'user_id' => $deanId,
            'user_role' => 2,
            'college_id' => $collegeId,
        ])
            ->put(route('users.update', $deanId), [
                'first_name' => 'Morgan Updated',
                'middle_name' => '',
                'last_name' => 'Dean',
                'employee_ID' => 'DEAN-001',
                'role' => 4,
                'acc_status' => 'Present',
            ])
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('users', [
            'id' => $deanId,
            'first_name' => 'Morgan Updated',
            'role' => 2,
        ]);
    }

    public function test_academic_details_and_scholarship_are_saved_on_create_and_update(): void
    {
        $collegeId = DB::table('college')->insertGetId([
            'college_name' => 'Academic Details College',
            'abbreviation' => 'ADC',
            'description' => '',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->withSession(['logged_in' => true])
            ->post(route('users.store'), [
                'first_name' => 'Taylor',
                'middle_name' => '',
                'last_name' => 'Faculty',
                'employee_ID' => 'AD-001',
                'email' => 'academic-details@example.com',
                'password' => 'password123',
                'role' => 3,
                'college_id' => $collegeId,
                'Academic_rank' => 'Instructor I',
                'educational_attainment' => 'Master of Science',
                'scholarship' => 'National Merit Scholarship',
            ])
            ->assertSessionHasNoErrors();

        $userId = DB::table('users')
            ->where('employee_ID', 'AD-001')
            ->value('id');

        $this->assertDatabaseHas('users', [
            'id' => $userId,
            'Academic_rank' => 'Instructor I',
            'educational_attainment' => 'Master of Science',
            'scholarship' => 'National Merit Scholarship',
        ]);

        $this->withSession(['logged_in' => true])
            ->put(route('users.update', $userId), [
                'first_name' => 'Taylor',
                'middle_name' => '',
                'last_name' => 'Faculty',
                'employee_ID' => 'AD-001',
                'role' => 3,
                'acc_status' => 'Present',
                'Academic_rank' => 'Instructor II',
                'educational_attainment' => 'Doctor of Philosophy',
                'scholarship' => 'Faculty Development Grant',
                'tutorial_class' => 'IT Support Lab',
                'designation' => 'Program Coordinator',
                'advisory_student_organization' => 'Technology Society',
                'employment_status' => 'Permanent',
                'equivalent_load_credits' => '2.5',
            ])
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('users', [
            'id' => $userId,
            'Academic_rank' => 'Instructor II',
            'educational_attainment' => 'Doctor of Philosophy',
            'scholarship' => 'Faculty Development Grant',
            'tutorial_class' => 'IT Support Lab',
            'designation' => 'Program Coordinator',
            'advisory_student_organization' => 'Technology Society',
            'employment_status' => 'Permanent',
            'equivalent_load_credits' => 2.5,
        ]);

        $this->withSession(['logged_in' => true])
            ->get(route('users.edit', $userId))
            ->assertOk()
            ->assertSee('IT Support Lab')
            ->assertSee('Program Coordinator')
            ->assertSee('Technology Society')
            ->assertSee('Permanent');

        $this->withSession([
            'logged_in' => true,
            'user_id' => $userId,
            'user_role' => 3,
            'college_id' => $collegeId,
        ])
            ->get(route('myschedule'))
            ->assertOk()
            ->assertSee('IT Support Lab')
            ->assertSee('Program Coordinator')
            ->assertSee('Technology Society')
            ->assertSee('Permanent');
    }

    public function test_three_advisory_classes_use_college_assignments_and_are_optional(): void
    {
        $collegeId = DB::table('college')->insertGetId([
            'college_name' => 'Advisory Classes College',
            'abbreviation' => 'ACC',
            'description' => '',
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
        $advisoryClassIds = [];
        foreach (['C', 'D', 'E'] as $section) {
            $advisoryClassIds[] = DB::table('program_classes')->insertGetId([
                'program_id' => $programId,
                'year_level' => 4,
                'section' => $section,
                'class_count' => 34,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
        $otherCollegeId = DB::table('college')->insertGetId([
            'college_name' => 'Other Advisory College',
            'abbreviation' => 'OAC',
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
        $otherAdvisoryClassId = DB::table('program_classes')->insertGetId([
            'program_id' => $otherProgramId,
            'year_level' => 1,
            'section' => 'A',
            'class_count' => 20,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $userId = DB::table('users')->insertGetId([
            'first_name' => 'Alex',
            'last_name' => 'Faculty',
            'middle_name' => '',
            'employee_ID' => 'ADV-001',
            'email' => 'advisory-class@example.com',
            'password' => bcrypt('secret'),
            'role' => 3,
            'college_id' => $collegeId,
            'class_count' => 12,
            'acc_status' => 'Present',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $session = $this->withSession([
            'logged_in' => true,
            'user_role' => 1,
        ]);
        $session->get(route('users.edit', $userId))
            ->assertOk()
            ->assertSee('BSIT4C - 34 students')
            ->assertSee('BSIT4D - 34 students')
            ->assertSee('BSIT4E - 34 students')
            ->assertDontSee('BSCS1A - 20 students');

        $session->put(route('users.update', $userId), [
            'first_name' => 'Alex',
            'middle_name' => '',
            'last_name' => 'Faculty',
            'employee_ID' => 'ADV-001',
            'role' => 3,
            'acc_status' => 'Present',
            'advisory_class_id_1' => $advisoryClassIds[0],
            'advisory_class_id_2' => $advisoryClassIds[1],
            'advisory_class_id_3' => $advisoryClassIds[2],
        ])->assertSessionHasNoErrors();

        $this->assertDatabaseHas('users', [
            'id' => $userId,
            'Advisory_class' => 'BSIT4C',
            'Advisory_class_2' => 'BSIT4D',
            'Advisory_class_3' => 'BSIT4E',
            'class_count' => 12,
        ]);

        $session->put(route('users.update', $userId), [
            'first_name' => 'Alex',
            'middle_name' => '',
            'last_name' => 'Faculty',
            'employee_ID' => 'ADV-001',
            'role' => 3,
            'acc_status' => 'Present',
            'advisory_class_id_1' => '',
            'advisory_class_id_2' => $advisoryClassIds[1],
            'advisory_class_id_3' => $advisoryClassIds[2],
        ])->assertSessionHasNoErrors();

        $this->assertDatabaseHas('users', [
            'id' => $userId,
            'Advisory_class' => null,
            'Advisory_class_2' => 'BSIT4D',
            'Advisory_class_3' => 'BSIT4E',
            'class_count' => 12,
        ]);

        $session->put(route('users.update', $userId), [
            'first_name' => 'Alex',
            'middle_name' => '',
            'last_name' => 'Faculty',
            'employee_ID' => 'ADV-001',
            'role' => 3,
            'acc_status' => 'Present',
            'advisory_class_id_1' => $otherAdvisoryClassId,
        ])->assertForbidden();
    }
}
