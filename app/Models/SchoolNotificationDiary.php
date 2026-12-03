<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SchoolNotificationDiary extends Model
{
    protected $table = 'b0367_diary';

    protected $fillable = ['owner_name', 'closed_flag', 'entry_body', 'attachment_ref', 'next_step', 'diary_note'];

    protected $casts = ['closed_flag' => 'boolean'];
}
