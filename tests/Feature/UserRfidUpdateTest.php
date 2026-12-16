<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class UserRfidUpdateTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_update_can_assign_replace_and_reject_an_already_assigned_rfid(): void
    {
        $collegeId = DB::table('college')->insertGetId([
            'college_name' => 'RFID Update College',
            'abbreviation' => 'RUC',
            'description' => '',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $adminId = DB::table('users')->insertGetId([
            'first_name' => 'Morgan',
            'last_name' => 'Admin',
            'middle_name' => '',
            'employee_ID' => 'RFID-ADMIN',
            'email' => 'rfid-admin@example.com',
            'password' => bcrypt('secret'),
            'role' => 1,
            'college_id' => $collegeId,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $userId = DB::table('users')->insertGetId([
            'first_name' => 'Avery',
            'last_name' => 'Dean',
            'middle_name' => '',
            'employee_ID' => 'RFID-001',
            'email' => 'rfid-target@example.com',
            'password' => bcrypt('secret'),
            'role' => 2,
            'college_id' => $collegeId,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        DB::table('users')->insert([
            'first_name' => 'Jordan',
            'last_name' => 'Faculty',
            'middle_name' => '',
            'employee_ID' => 'RFID-002',
            'email' => 'rfid-existing@example.com',
            'password' => bcrypt('secret'),
            'role' => 3,
            'college_id' => $collegeId,
            'RFID_code' => 'taken-uid',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $session = [
            'logged_in' => true,
            'user_id' => $adminId,
            'user_role' => 1,
            'college_id' => $collegeId,
        ];
        $payload = [
            'first_name' => 'Avery',
            'middle_name' => '',
            'last_name' => 'Dean',
            'employee_ID' => 'RFID-001',
            'role' => 2,
            'acc_status' => 'Present',
        ];

        $this->withSession($session)
            ->get(route('users.index'))
            ->assertOk()
            ->assertSee('editRfidInput' . $userId)
            ->assertSee('No RFID assigned. Tap a card to assign or replace.');

        $this->withSession($session)
            ->put(route('users.update', $userId), array_merge($payload, ['RFID_code' => ' a1b2c3d4 ']))
            ->assertRedirect(route('users.index'))
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('users', [
            'id' => $userId,
            'RFID_code' => 'A1B2C3D4',
        ]);

        $this->withSession($session)
            ->put(route('users.update', $userId), array_merge($payload, ['RFID_code' => 'E5F6A7B8']))
            ->assertRedirect(route('users.index'))
            ->assertSessionHasNoErrors();

        $this->withSession($session)
            ->put(route('users.update', $userId), array_merge($payload, ['RFID_code' => 'TAKEN-UID']))
            ->assertSessionHasErrors(['RFID_code']);

        $this->assertDatabaseHas('users', [
            'id' => $userId,
            'RFID_code' => 'E5F6A7B8',
        ]);
    }
}
