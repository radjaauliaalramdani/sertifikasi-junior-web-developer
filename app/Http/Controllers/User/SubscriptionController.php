<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\Subscription;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SubscriptionController extends Controller
{
    public function create(Service $service)
    {
        if (! Auth::user()->isProfileComplete()) {
            return redirect()->route('profile.edit')
                ->with('warning', 'Silakan lengkapi profil Anda sebelum melakukan pemesanan.');
        }

        return view('user.subscribe', compact('service'));
    }

    public function store(Request $request, Service $service)
    {
        if (! Auth::user()->isProfileComplete()) {
            return redirect()->route('profile.edit')
                ->with('warning', 'Silakan lengkapi profil Anda sebelum melakukan pemesanan.');
        }

        $validated = $request->validate([
            'notes' => 'nullable|string|max:1000',
        ], [
            'notes.max' => 'Catatan maksimal 1000 karakter.',
        ]);

        // Check if user already has pending subscription for this service
        $existingPending = Subscription::where('user_id', Auth::id())
            ->where('service_id', $service->id)
            ->where('status', 'pending')
            ->exists();

        if ($existingPending) {
            return redirect()
                ->back()
                ->with('error', 'Anda sudah memiliki pengajuan yang sedang diproses untuk layanan ini.');
        }

        Subscription::create([
            'user_id' => Auth::id(),
            'service_id' => $service->id,
            'notes' => $validated['notes'] ?? null,
            'status' => 'pending',
        ]);

        return redirect()
            ->route('user.dashboard')
            ->with('success', 'Pengajuan langganan berhasil dikirim! Silakan tunggu konfirmasi dari admin.');
    }
}
