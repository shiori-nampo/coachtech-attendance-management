<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Application;

class RequestController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status','pending');

        $applications = Application::with(['user', 'attendance'])
            ->where('status', $status)
            ->get();

        return view('requests.index',compact('applications', 'status'));
    }
}
