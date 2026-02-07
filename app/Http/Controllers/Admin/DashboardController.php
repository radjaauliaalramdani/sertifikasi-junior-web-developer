<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use App\Models\Service;
use App\Models\Subscription;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'services' => Service::count(),
            'galleries' => Gallery::count(),
            'users' => User::where('role', 'user')->count(),
            'subscriptions' => [
                'total' => Subscription::count(),
                'pending' => Subscription::where('status', 'pending')->count(),
                'approved' => Subscription::where('status', 'approved')->count(),
                'rejected' => Subscription::where('status', 'rejected')->count(),
            ],
        ];

        $recentSubscriptions = Subscription::with(['user', 'service'])
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentSubscriptions'));
    }
}
