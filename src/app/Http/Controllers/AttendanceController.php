<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Attendance;
use Carbon\Carbon;
use App\Http\Requests\AttendanceDetailRequest;
use App\Models\Application;

class AttendanceController extends Controller
{
    public function create()
    {
        $user = auth()->user();

        $attendance = Attendance::where('user_id', $user->id)
            ->whereDate('work_date', today())
            ->first();

        if (!$attendance) {
            $status = 'before_work';
            $statusLabel = '勤務外';
        } elseif ($attendance->clock_out) {
            $status = 'finished';
            $statusLabel = '退勤済';
        } elseif ($attendance->breakTimes()->whereNull('finish_time')->exists()) {
            $status = 'breaking';
            $statusLabel = '休憩中';
        } else {
            $status = 'working';
            $statusLabel = '出勤中';
        }

        $dayMap = [
            'Sun' => '日',
            'Mon' => '月',
            'Tue' => '火',
            'Wed' => '水',
            'Thu' => '木',
            'Fri' => '金',
            'Sat' => '土',
        ];

        $now = Carbon::now();

        return view('attendance.create',[
            'status' => $status,
            'statusLabel' => $statusLabel,
            'nowDate' => now()->format('Y年m月j日') . '(' . $dayMap[$now->format('D')] . ')',
            'nowTime' => now()->format('H:i'),
            'afterWork' => session('afterWork'),
        ]);
    }

    public function store(Request $request)
    {
        $user = auth()->user();
        $today = now()->toDateString();

        $attendance = Attendance::where('user_id', $user->id)
            ->whereDate('work_date', $today)
            ->first();

        if ($request->action === 'clock_in' && !$attendance) {
                Attendance::create([
                    'user_id' => $user->id,
                    'work_date' => $today,
                    'clock_in' => now(),
                ]);

        } elseif ($request->action === 'clock_out' && $attendance && !$attendance->clock_out) {
            $attendance->update([
                'clock_out' => now(),
            ]);

            return redirect()
                ->route('attendance.create')
                ->with('afterWork',true);

        } elseif ($request->action === 'break_start' && $attendance) {
            $attendance->breakTimes()->create([
                'start_time' => now(),
            ]);

        } elseif ($request->action === 'break_end' && $attendance) {
            $break = $attendance->breakTimes()
            ->whereNull('finish_time')
            ->latest()
            ->first();

            if ($break) {
                $break->update([
                'finish_time' => now(),
            ]);
        }
    }

        return redirect()->route('attendance.create');
    }

    public function index(Request $request)
    {
        $user = auth()->user();

        $month = $request->get('month',now()->format('Y-m'));
        $current = \Carbon\Carbon::createFromFormat('Y-m', $month)->startOfMonth();

        $dates = [];
        $start = $current->copy()->startOfMonth();
        $end = $current->copy()->endOfMonth();

        while ($start <= $end) {
            $dates[] = $start->copy();
            $start->addDay();
        }

        $attendances = Attendance::with('breakTimes')
            ->where('user_id',auth()->id())
            ->whereBetween('work_date',[
                $current->copy()->startOfMonth()->toDateString(),
                $current->copy()->endOfMonth()->toDateString(),
            ])
            ->get()
            ->keyBy(fn ($a) => $a->work_date->toDateString());

        return view('attendance.index', compact(
            'current',
            'dates',
            'attendances',
        ))->with('currentMonth', $current->format('Y/m'))
          ->with('currentDate', $current)
          ->with('detailRoute', 'attendance.show');
    }

    public function show($id)
    {
        $attendance = Attendance::with('breakTimes','user')
            ->findOrFail($id);

        $isEditable = $attendance->application === null
            || $attendance->application->status !== 'pending';

        return view('attendance.detail',compact('attendance','isEditable'));
    }

    public function update(AttendanceDetailRequest $request, $id)
    {
        $attendance = Attendance::with('application')->findOrFail($id);

        if ($attendance->application) {
            return redirect()
                ->back()
                ->with('error', 'すでに申請済です');
        };

        Application::create([
            'attendance_id' => $attendance->id,
            'user_id' => auth()->id(),
            'status' => 'pending',
            'requested_data' => [
                'clock_in' => $request->clock_in,
                'clock_out' => $request->clock_out,
                'breaks' => $request->breaks,
                'remarks' => $request->remarks,
            ],
        ]);

        return redirect()
            ->route('attendance.show', $attendance->id)
            ->with('message','修正申請を送信しました');
    }
}
