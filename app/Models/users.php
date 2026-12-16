<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class users extends model
{
    use SoftDeletes;

protected $table = 'users';

    protected $hidden = ['password'];

    protected $casts = [
        'password' => 'hashed',
    ];

    protected $fillable = [
        'first_name',
        'last_name',
        'middle_name', 
        'Academic_rank',
        'educational_attainment',
        'scholarship',
        'equivalent_load_credits',
        'college_id',
        'employee_ID',
        'role',
        'email',
        'password',
        'course',
        'year_level',
        'profile_picture_mime',
        'profile_picture_data',
        'RFID_code',
        'acc_status',
        'status',
    ];

    protected $course = '';

    public function setCourseAttribute()
    {
        $this->attributes['course'] = '';
    }

}
