<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Attendance;

class AdminStaffController extends Controller
{
    public function index()
    {
        $users = User::where('is_admin', false)->get();

        return view('admin.staff.index', compact('users'));
    }

    public function show(Request $request, $user_id)
    {
        $user = User::findOrFail($user_id);

        $month = $request->get('month', now()->format('Y-m'));
        $current = \Carbon\Carbon::createFromFormat('Y-m', $month)->startOfMonth();

        $dates = [];
        $start = $current->copy()->startOfMonth();
        $end = $current->copy()->endOfMonth();

        while ($start <= $end) {
            $dates[] = $start->copy();
            $start->addDay();
        }

        $attendances = Attendance::with('breakTimes')
            ->where('user_id', $user_id)
            ->whereBetween('work_date',[
                $current->copy()->startOfMonth()->toDateString(),
                $current->copy()->endOfMonth()->toDateString(),
            ])
            ->get()
            ->keyBy(fn ($a) => $a->work_date->toDateString());

        return view('admin.staff.attendance', compact(
            'user',
            'current',
            'dates',
            'attendances',
        ))->with('currentMonth', $current->format('Y/m'))
          ->with('currentDate', $current)
          ->with('detailRoute', 'admin.show');
    }

    public function exportCsv(Request $request, $user_id)
    {
        $user = User::findOrFail($user_id);
        $month = $request->query('month', now()->format('Y/m'));
        $date = \Carbon\Carbon::parse($month);

        $attendances = Attendance::where('user_id', $user_id)
            ->whereMonth('work_date', $date->month)
            ->whereYear('work_date', $date->year)
            ->get();

        $csvData = "日付,出勤,退勤,休憩,合計\n";

        foreach ($attendances as $attendance) {
            $csvData .= sprintf(
                "%s,%s,%s,%s,%s\n",
                $attendance->work_date->format('Y/m/d'),
                $attendance->clock_in?->format('H:i') ?? '-',
                $attendance->clock_out?->format('H:i') ?? '-',
                $attendance->break_minutes ?? '0',
                $attendance->working_time_formatted ?? '-'
            );
        }

        $csvData = mb_convert_encoding($csvData, 'SJIS-win', 'UTF-8');

        $fileName = $month . '-' . $user->name . '-勤怠.csv';

        return response($csvData)
            ->header('Content-Type', 'text/csv')
            ->header('Content-Disposition', "attachment; filename={$fileName}");
    }
}
