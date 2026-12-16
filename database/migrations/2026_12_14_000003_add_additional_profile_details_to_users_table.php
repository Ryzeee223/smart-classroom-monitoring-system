<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->string('tutorial_class', 150)->nullable();
            $table->string('designation', 150)->nullable();
            $table->string('advisory_student_organization', 150)->nullable();
            $table->string('employment_status', 100)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->dropColumn([
                'tutorial_class',
                'designation',
                'advisory_student_organization',
                'employment_status',
            ]);
        });
    }
};
