<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SchoolNotificationParty extends Model
{
    protected $table = 'b0367_party';

    protected $fillable = ['learner_name', 'guardian_name', 'attendance_pct', 'enrolled_on', 'renewal_on', 'source_name'];

    protected $casts = ['enrolled_on' => 'date', 'renewal_on' => 'date'];
}
