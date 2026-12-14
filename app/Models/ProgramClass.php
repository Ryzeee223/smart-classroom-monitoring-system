<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProgramClass extends Model
{
    protected $fillable = [
        'program_id',
        'year_level',
        'section',
        'class_count',
    ];

    protected $casts = [
        'year_level' => 'integer',
        'class_count' => 'integer',
    ];

    public function program()
    {
        return $this->belongsTo(Programs::class, 'program_id');
    }
}
