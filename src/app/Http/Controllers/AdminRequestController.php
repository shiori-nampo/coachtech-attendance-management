<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Application;
use Carbon\Carbon;

class AdminRequestController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status','pending');

        $applications = Application::with(['user', 'attendance'])
            ->where('status', $status)
            ->get();

        return view('admin.requests.index',compact('applications', 'status'));
    }

    public function show($attendance_correct_request_id)
    {
        $application = Application::with(['user','attendance'])
            ->findOrFail($attendance_correct_request_id);

        $requested = $application->requested_data;

        if (!empty($requested['clock_in'])) {
            $requested['clock_in'] = Carbon::parse($requested['clock_in'])->format('H:i');
        }

        if (!empty($requested['clock_out'])) {
            $requested['clock_out'] = Carbon::parse($requested['clock_out'])->format('H:i');
        }


        return view('admin.requests.approval', compact('application', 'requested'));
    }

    public function approve($id)
    {
        $application = Application::with('attendance')->findOrFail($id);

        $requested = $application->requested_data;

        $attendance = $application->attendance;

        $attendance->update([
            'clock_in' => $requested['clock_in'] ?? $attendance->clock_in,
            'clock_out' => $requested['clock_out'] ?? $attendance->clock_out,
        ]);

        $breaks = $requested['breaks'] ?? [];

        if (isset($breaks[0])) {
            $attendance->update([
                'break_start' => $breaks[0]['start'],
                'break_end' => $breaks[0]['end'],
            ]);
        }

        if(isset($breaks[1])) {
            $attendance->update([
                'break2_start' => $breaks[1]['start'],
                'break2_end' => $breaks[1]['end'],
            ]);
        }

        $attendance->update([
            'remarks' => $requested['remarks'] ?? null,
        ]);

        $application->update([
            'status' => 'approved',
        ]);

        return redirect()->route('requests.approve',['attendance_correct_request_id' => $application->id])
                        ->with('message', '承認が完了しました');
    }
}
