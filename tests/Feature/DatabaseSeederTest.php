<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class DatabaseSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_default_seed_data_can_be_created_more_than_once(): void
    {
        $this->seed();
        $this->seed();

        $this->assertDatabaseCount('college', 2);
        $this->assertDatabaseCount('users', 4);
        $this->assertDatabaseCount('building', 1);
        $this->assertDatabaseCount('courses', 1);
        $this->assertDatabaseCount('programs', 1);
        $this->assertDatabaseCount('room', 1);
        $this->assertDatabaseCount('program_classes', 1);

        $this->assertNotNull(
            DB::table('users')->where('employee_ID', '22-03940')->value('college_id')
        );
        $this->assertSame(
            DB::table('college')->where('abbreviation', 'CCIT')->value('id'),
            DB::table('users')->where('employee_ID', '44-4444')->value('college_id')
        );
    }
}
