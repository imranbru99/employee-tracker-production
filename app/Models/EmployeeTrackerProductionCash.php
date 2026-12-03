<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmployeeTrackerProductionCash extends Model
{
    protected $table = 'b0169_cash';

    protected $fillable = ['payer_name', 'issued_on', 'due_on', 'paid_amount', 'reference_code', 'chase_on'];

    protected $casts = ['issued_on' => 'date', 'due_on' => 'date', 'paid_amount' => 'decimal:2', 'chase_on' => 'date'];
}
