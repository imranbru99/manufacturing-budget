<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ManufacturingBudgetSupply extends Model
{
    protected $table = 'b0175_supply';

    protected $fillable = ['item_name', 'sku_code', 'lead_days', 'min_order', 'warehouse_name', 'supply_note'];

    protected $casts = [];
}
