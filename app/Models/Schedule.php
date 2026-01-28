<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Schedule extends Model
{
    protected $fillable = [
        'day',          // 1..5 (Senin..Jumat)
        'slot_label',   // "Jam ke-1" dll
        'type',         // lesson | break
        'start_time',   // "07:15"
        'end_time',     // "07:55"
        'subject',
        'teacher_name',
        'photo_path',
    ];
}
