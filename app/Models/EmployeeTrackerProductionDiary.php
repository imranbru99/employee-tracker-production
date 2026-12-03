<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmployeeTrackerProductionDiary extends Model
{
    protected $table = 'b0169_diary';

    protected $fillable = ['witness_name', 'public_flag', 'happened_on', 'happened_at', 'closed_flag', 'entry_body'];

    protected $casts = ['public_flag' => 'boolean', 'happened_on' => 'date', 'happened_at' => 'datetime', 'closed_flag' => 'boolean'];
}
