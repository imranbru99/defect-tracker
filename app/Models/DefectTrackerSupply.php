<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DefectTrackerSupply extends Model
{
    protected $table = 'b0167_supply';

    protected $fillable = ['item_name', 'sku_code', 'last_cost', 'contact_name', 'quality_ok', 'currency_code'];

    protected $casts = ['last_cost' => 'decimal:2', 'quality_ok' => 'boolean'];
}
