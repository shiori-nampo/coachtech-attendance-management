<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Attendance;
use Carbon\Carbon;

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

    public function show()
    {
        return view('admin.show');
    }
}
