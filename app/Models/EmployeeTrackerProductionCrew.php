<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmployeeTrackerProductionCrew extends Model
{
    protected $table = 'b0169_crew';

    protected $fillable = ['role_title', 'shift_name', 'phone_no', 'hired_on', 'skill_name', 'badge_code'];

    protected $casts = ['hired_on' => 'date'];
}
