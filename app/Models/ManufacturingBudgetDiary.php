<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ManufacturingBudgetDiary extends Model
{
    protected $table = 'b0175_diary';

    protected $fillable = ['witness_name', 'attachment_ref', 'minutes_spent', 'happened_on', 'happened_at', 'entry_body'];

    protected $casts = ['happened_on' => 'date', 'happened_at' => 'datetime'];
}
