<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DefectTrackerDiary extends Model
{
    protected $table = 'b0167_diary';

    protected $fillable = ['witness_name', 'attachment_ref', 'diary_note', 'happened_on', 'happened_at', 'follow_up_on'];

    protected $casts = ['happened_on' => 'date', 'happened_at' => 'datetime', 'follow_up_on' => 'date'];
}
