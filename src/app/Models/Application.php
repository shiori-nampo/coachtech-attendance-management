<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Application extends Model
{
    use HasFactory;

    public function attendance()
    {
        return $this->belongsTo(Attendance::class);
    }

    public function applicationBreakTime()
    {
        return $this->hasMany(ApplicationBreakTime::class);
    }

    protected $fillable = [
        'attendance_id',
        'request_clock_in',
        'request_clock_out',
        'remarks',
        'status',
    ];
}
