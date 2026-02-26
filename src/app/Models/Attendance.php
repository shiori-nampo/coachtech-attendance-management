<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Attendance extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'work_date',
        'clock_in',
        'clock_out',
    ];

    protected $casts = [
        'work_date' => 'date',
        'clock_in' => 'datetime:H:i',
        'clock_out' => 'datetime:H:i',
    ];



    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function breakTimes()
    {
        return $this->hasMany(BreakTime::class);
    }

    public function application()
    {
        return $this->hasOne(Application::class);
    }




    public function getBreakMinutesAttribute()
    {
        return $this->breakTimes
            ->whereNotNull('finish_time')
            ->sum(function ($break) {
                return Carbon::parse($break->start_time)
                    ->diffInMinutes(Carbon::parse($break->finish_time));
            });
    }

    public function getWorkingTimeFormattedAttribute()
    {
        if ($this->working_minutes === null) {
            return '';
        }

        return gmdate('H:i', $this->working_minutes * 60);
    }

    public function getWorkingMinutesAttribute()
    {
        if (!$this->clock_in || !$this->clock_out) {
            return null;
        }

        $total = $this->clock_in->diffInMinutes($this->clock_out);

        return $total - $this->break_minutes;
    }


}
