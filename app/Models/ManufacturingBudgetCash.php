<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ManufacturingBudgetCash extends Model
{
    protected $table = 'b0175_cash';

    protected $fillable = ['payer_name', 'issued_on', 'due_on', 'currency_code', 'late_fee', 'money_note'];

    protected $casts = ['issued_on' => 'date', 'due_on' => 'date', 'late_fee' => 'decimal:2'];
}
