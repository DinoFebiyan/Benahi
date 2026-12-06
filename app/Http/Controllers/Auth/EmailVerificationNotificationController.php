<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class EmailVerificationNotificationController extends Controller
{
    /**
     * Send a new email verification notification.
     */
    public function store(Request $request): RedirectResponse
    {
        if ($request->user()->hasVerifiedEmail()) {
            return redirect()->intended($this->dashboardUrl());
        }

        $request->user()->sendEmailVerificationNotification();

        return back()->with('status', 'verification-link-sent');
    }

    private function dashboardUrl(): string
    {
        return match (auth()->user()->role) {
            'admin' => route('admin.dashboard', absolute: false),
            'teknisi' => route('teknisi.dashboard', absolute: false),
            default => route('pengguna.dashboard', absolute: false),
        };
    }
}
