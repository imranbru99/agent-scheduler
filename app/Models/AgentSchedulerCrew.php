<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AgentSchedulerCrew extends Model
{
    protected $table = 'b0414_crew';

    protected $fillable = ['phone_no', 'hours_week', 'review_on', 'crew_note', 'emergency_name', 'language_name'];

    protected $casts = ['review_on' => 'date'];
}
