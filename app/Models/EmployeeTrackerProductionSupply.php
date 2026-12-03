<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmployeeTrackerProductionSupply extends Model
{
    protected $table = 'b0169_supply';

    protected $fillable = ['item_name', 'sku_code', 'last_cost', 'quality_ok', 'warehouse_name', 'currency_code'];

    protected $casts = ['last_cost' => 'decimal:2', 'quality_ok' => 'boolean'];
}
