<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $applications = $request->user()->applications()->with('opportunity')->latest()->get();
        return view('dashboard', compact('applications'));
    }
}
