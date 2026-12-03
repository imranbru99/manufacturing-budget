<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ManufacturingBudgetCrew extends Model
{
    protected $table = 'b0175_crew';

    protected $fillable = ['role_title', 'shift_name', 'phone_no', 'station_name', 'crew_note', 'language_name'];

    protected $casts = [];
}
