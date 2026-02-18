<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Application;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\AdminRequestController;


class RequestController extends Controller
{
    public function index(Request $request)
    {
        if (Auth::user()->is_admin) {
            return app(AdminRequestController::class)->index($request);
        }


        $status = $request->query('status','pending');

        $applications = Application::with(['attendance'])
            ->where('user_id', Auth::id())
            ->where('status', $status)
            ->get();

        return view('requests.index',compact('applications', 'status'));
    }
}
