<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SchoolNotificationCrew extends Model
{
    protected $table = 'b0367_crew';

    protected $fillable = ['phone_no', 'review_on', 'badge_code', 'emergency_name', 'language_name', 'hourly_rate'];

    protected $casts = ['review_on' => 'date', 'hourly_rate' => 'decimal:2'];
}
