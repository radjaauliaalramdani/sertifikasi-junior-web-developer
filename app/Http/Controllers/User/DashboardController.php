<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $subscriptions = Auth::user()
            ->subscriptions()
            ->with('service')
            ->latest()
            ->get();

        $services = \App\Models\Service::orderBy('name')->get();

        return view('user.dashboard', compact('subscriptions', 'services'));
    }
}
