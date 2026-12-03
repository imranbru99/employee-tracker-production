<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmployeeTrackerProductionRecord extends Model
{
    protected $table = 'b0169_record';

    protected $fillable = ['work_order_no', 'batch_code', 'qty_good', 'released', 'opened_on', 'source_name'];

    protected $casts = ['released' => 'boolean', 'opened_on' => 'date'];
}
