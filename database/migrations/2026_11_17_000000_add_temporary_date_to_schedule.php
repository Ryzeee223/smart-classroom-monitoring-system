<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('schedule', function (Blueprint $table): void {
            $table->date('temporary_date')->nullable()->after('School_year');
        });
    }

    public function down(): void
    {
        Schema::table('schedule', function (Blueprint $table): void {
            $table->dropColumn('temporary_date');
        });
    }
};