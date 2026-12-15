<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class DashboardHeaderTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_header_displays_the_signed_in_users_full_name_and_role(): void
    {
        $collegeId = DB::table('college')->insertGetId([
            'college_name' => 'Dashboard Header College',
            'abbreviation' => 'DHC',
            'description' => '',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $userId = DB::table('users')->insertGetId([
            'first_name' => 'Riley',
            'middle_name' => 'Jordan',
            'last_name' => 'Lee',
            'employee_ID' => 'DH-001',
            'email' => 'dashboard-header@example.com',
            'password' => bcrypt('secret'),
            'role' => 4,
            'college_id' => $collegeId,
            'acc_status' => 'Present',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->withSession([
            'logged_in' => true,
            'user_id' => $userId,
            'user_role' => 4,
            'college_id' => $collegeId,
        ])
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Riley Jordan Lee')
            ->assertSee('Program Head')
            ->assertSee('Update Profile')
            ->assertSee('Request Letter')
            ->assertSee(route('profile.name.update'), false)
            ->assertSee(route('profile.request.store'), false)
            ->assertSee('Confirm and Send')
            ->assertSee('rfinsidePortalModal', false)
            ->assertSee('rfinsideNotificationsHandlerBound', false);
    }
}
