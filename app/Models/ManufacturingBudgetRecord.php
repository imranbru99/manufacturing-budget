<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ManufacturingBudgetRecord extends Model
{
    protected $table = 'b0175_record';

    protected $fillable = ['budget_name', 'period_label', 'planned_amt', 'qty_good', 'unit_cost', 'released'];

    protected $casts = ['planned_amt' => 'decimal:2', 'unit_cost' => 'decimal:2', 'released' => 'boolean'];
}
