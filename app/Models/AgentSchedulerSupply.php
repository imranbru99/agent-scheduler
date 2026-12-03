<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AgentSchedulerSupply extends Model
{
    protected $table = 'b0414_supply';

    protected $fillable = ['warehouse_name', 'supply_note', 'tax_number', 'currency_code', 'last_cost', 'quality_ok'];

    protected $casts = ['last_cost' => 'decimal:2', 'quality_ok' => 'boolean'];
}
