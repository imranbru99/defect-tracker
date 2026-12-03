<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DefectTrackerCash extends Model
{
    protected $table = 'b0167_cash';

    protected $fillable = ['payer_name', 'issued_on', 'due_on', 'tax_amount', 'reference_code', 'currency_code'];

    protected $casts = ['issued_on' => 'date', 'due_on' => 'date', 'tax_amount' => 'decimal:2'];
}
