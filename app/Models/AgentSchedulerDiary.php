<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AgentSchedulerDiary extends Model
{
    protected $table = 'b0414_diary';

    protected $fillable = ['witness_name', 'attachment_ref', 'diary_note', 'follow_up_on', 'entry_body', 'severity'];

    protected $casts = ['follow_up_on' => 'date'];
}
