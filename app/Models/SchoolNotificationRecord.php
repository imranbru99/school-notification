<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SchoolNotificationRecord extends Model
{
    protected $table = 'b0367_record';

    protected $fillable = ['student_code', 'course_name', 'session_on', 'present_flag', 'location_name', 'external_ref'];

    protected $casts = ['session_on' => 'date', 'present_flag' => 'boolean'];
}
