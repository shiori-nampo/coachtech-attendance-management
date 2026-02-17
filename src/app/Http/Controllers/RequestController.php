<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Application;
use Illuminate\Support\Facades\Auth;

class RequestController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status','pending');

        $applications = Application::with(['attendance'])
            ->where('user_id', Auth::id())
            ->where('status', $status)
            ->get();

        return view('requests.index',compact('applications', 'status'));
    }
}
