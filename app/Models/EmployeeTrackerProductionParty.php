<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmployeeTrackerProductionParty extends Model
{
    protected $table = 'b0169_party';

    protected $fillable = ['account_name', 'contact_name', 'city_name', 'credit_ok', 'external_ref', 'sequence_no'];

    protected $casts = ['credit_ok' => 'boolean'];
}
