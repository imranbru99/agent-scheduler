<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AgentSchedulerParty extends Model
{
    protected $table = 'b0414_party';

    protected $fillable = ['account_name', 'contact_name', 'since_on', 'priority_band', 'tax_amount', 'balance_due'];

    protected $casts = ['since_on' => 'date', 'tax_amount' => 'decimal:2', 'balance_due' => 'decimal:2'];
}
