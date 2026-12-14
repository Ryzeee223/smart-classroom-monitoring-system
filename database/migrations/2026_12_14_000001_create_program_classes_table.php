<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('program_classes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('program_id')->constrained('programs')->onDelete('cascade');
            $table->unsignedTinyInteger('year_level');
            $table->string('section', 1);
            $table->unsignedInteger('class_count');
            $table->timestamps();

            $table->unique(['program_id', 'year_level', 'section']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('program_classes');
    }
};
