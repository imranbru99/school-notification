<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SchoolNotificationSupply extends Model
{
    protected $table = 'b0367_supply';

    protected $fillable = ['warehouse_name', 'supply_note', 'pack_qty', 'lead_days', 'preferred', 'contract_until'];

    protected $casts = ['preferred' => 'boolean', 'contract_until' => 'date'];
}
