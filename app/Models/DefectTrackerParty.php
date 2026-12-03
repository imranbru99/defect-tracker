<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DefectTrackerParty extends Model
{
    protected $table = 'b0167_party';

    protected $fillable = ['account_name', 'contact_name', 'city_name', 'credit_ok', 'window_start', 'external_ref'];

    protected $casts = ['credit_ok' => 'boolean', 'window_start' => 'datetime'];
}
