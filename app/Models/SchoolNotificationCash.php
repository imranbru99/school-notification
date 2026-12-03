<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SchoolNotificationCash extends Model
{
    protected $table = 'b0367_cash';

    protected $fillable = ['reference_code', 'currency_code', 'due_on', 'net_amount', 'method_name', 'money_state'];

    protected $casts = ['due_on' => 'date', 'net_amount' => 'decimal:2'];
}
