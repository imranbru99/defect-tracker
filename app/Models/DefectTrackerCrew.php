<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DefectTrackerCrew extends Model
{
    protected $table = 'b0167_crew';

    protected $fillable = ['role_title', 'shift_name', 'hourly_rate', 'overtime_ok', 'badge_code', 'language_name'];

    protected $casts = ['hourly_rate' => 'decimal:2', 'overtime_ok' => 'boolean'];
}
