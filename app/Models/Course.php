<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Course extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'courses';

    protected $fillable = [
        'college_id',
        'course_code',
        'course_name',
        'lecture_units',
        'lab_units',
        'units',
    ];

    protected $casts = [
        'lecture_units' => 'integer',
        'lab_units' => 'integer',
        'units' => 'integer',
    ];

    protected static function booted(): void
    {
        static::saving(function (Course $course) {
            if ($course->lecture_units !== null && $course->lab_units !== null) {
                $course->units = (int) $course->lecture_units + (int) $course->lab_units;
            }
        });
    }

    public function getFteUnitsAttribute(): int
    {
        return (int) ($this->units ?? 0);
    }

    public function course()
    {
        return $this->hasMany(Course::class);
    }

    public function college()
    {
        return $this->belongsTo(College, 'college_id');
    }
}
