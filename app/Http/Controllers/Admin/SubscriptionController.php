<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Subscription;
use Illuminate\Http\Request;

class SubscriptionController extends Controller
{
    public function index(Request $request)
    {
        $query = Subscription::with(['user.userDetail', 'service'])->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $subscriptions = $query->get();

        return view('admin.subscriptions.index', compact('subscriptions'));
    }

    public function show(Subscription $subscription)
    {
        $subscription->load(['user', 'service']);
        return view('admin.subscriptions.show', compact('subscription'));
    }

    public function approve(Subscription $subscription)
    {
        $subscription->update(['status' => 'approved']);

        return redirect()
            ->back()
            ->with('success', 'Pengajuan berhasil disetujui!');
    }

    public function reject(Subscription $subscription)
    {
        $subscription->update(['status' => 'rejected']);

        return redirect()
            ->back()
            ->with('success', 'Pengajuan berhasil ditolak!');
    }

    public function destroy(Subscription $subscription)
    {
        $subscription->delete();

        return redirect()
            ->route('admin.subscriptions.index')
            ->with('success', 'Pengajuan berhasil dihapus!');
    }
}
