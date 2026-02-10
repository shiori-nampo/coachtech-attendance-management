<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BreakTime extends Model
{
    use HasFactory;

    public function attendance()
    {
        return $this->belongsTo(Attendance::class);
    }

    protected $fillable = [
        'attendance_id',
        'start_time',
        'finish_time',
    ];

    protected $casts = [
        'start_time' => 'datetime',
        'finish_time' => 'datetime',
    ];
}
