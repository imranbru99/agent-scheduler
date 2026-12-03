<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AgentSchedulerRecord extends Model
{
    protected $table = 'b0414_record';

    protected $fillable = ['property_code', 'address_line', 'agent_name', 'due_on', 'handler_name', 'window_end'];

    protected $casts = ['due_on' => 'date', 'window_end' => 'datetime'];
}
