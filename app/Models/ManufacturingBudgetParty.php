<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ManufacturingBudgetParty extends Model
{
    protected $table = 'b0175_party';

    protected $fillable = ['account_name', 'contact_name', 'city_name', 'account_note', 'channel_name', 'condition_note'];

    protected $casts = [];
}
