<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::transaction(function (): void {
            DB::table('users')->where('role', 3)->delete();
            DB::table('users')
                ->whereIn('role', [4, 5])
                ->update(['role' => DB::raw('role - 1')]);
        });
    }

    public function down(): void
    {
        // Assistant Dean accounts deleted by up() cannot be restored.
        DB::table('users')
            ->whereIn('role', [3, 4])
            ->update(['role' => DB::raw('role + 1')]);
    }
};
