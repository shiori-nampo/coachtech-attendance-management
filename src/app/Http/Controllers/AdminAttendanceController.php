<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Attendance;
use Carbon\Carbon;
use App\Http\Requests\AttendanceDetailRequest;

class AdminAttendanceController extends Controller
{
    public function index(Request $request)
    {
        $currentDate = $request->date ? Carbon::createFromFormat('Y-m-d', $request->date) : Carbon::today();

        $prevDate = $currentDate->copy()->subDay();
        $nextDate = $currentDate->copy()->addDay();

        $attendances = Attendance::with('user')
            ->whereDate('work_date', $currentDate)
            ->get();

        return view('admin.index', compact(
            'currentDate',
            'prevDate',
            'nextDate',
            'attendances'
        ));
    }

    public function show($attendanceId)
    {
        $attendance = Attendance::with(['user','breakTimes'])
            ->findOrFail($attendanceId);

        $isLocked = $attendance->application?->status === 'pending';

        return view('admin.detail', compact(
            'attendance',
            'isLocked'
        ));
    }

    public function update(AttendanceDetailRequest $request, Attendance $attendance)
    {
        if ($attendance->application?->status === 'pending') {
            abort(403);
        }

        DB::transaction(function () use ($request, $attendance) {
            $attendance->update([
                'clock_in' => $request->clock_in,
                'clock_out'=> $request->clock_out,
                'remarks' => $request->remarks,
            ]);

            $attendance->breakTimes()->delete();

            foreach ($request->breaks ?? [] as $break) {
                if ($break['start'] && $break['end']) {
                    $attendance->breakTimes()->create([
                        'start_time' => $break['start'],
                        'finish_time' => $break['end'],
                    ]);
                }
            }
        });

        return redirect()
            ->route('admin.attendance.show', $attendance)
            ->with('success', '勤怠を修正しました');
    }
}
