<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DefectTrackerRecord extends Model
{
    protected $table = 'b0167_record';

    protected $fillable = ['work_order_no', 'batch_code', 'qty_good', 'released', 'reference_code', 'sequence_no'];

    protected $casts = ['released' => 'boolean'];
}
