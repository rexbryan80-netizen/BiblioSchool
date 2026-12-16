<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\LoginChallenge;
use App\Notifications\LoginOtpNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class LoginOtpController extends Controller
{
    private function pendingChallenge(Request $request): ?LoginChallenge
    {
        $userId = $request->session()->get('pending_login_user_id');
        $challengeId = $request->session()->get('pending_login_challenge_id');

        if (!$userId || !$challengeId) {
            return null;
        }

        $challenge = LoginChallenge::where('id', $challengeId)
            ->where('user_id', $userId)
            ->where(
                'session_hash',
                hash('sha256', $request->session()->getId())
            )
            ->first();

        if (!$challenge) {
            return null;
        }

        if ($challenge->expires_at->isPast()) {
            $challenge->delete();

            $request->session()->forget([
                'pending_login_user_id',
                'pending_login_challenge_id',
            ]);

            return null;
        }

        return $challenge;
    }

    public function create(Request $request)
    {
        if (!$this->pendingChallenge($request)) {
            return redirect()->route('login')->withErrors([
                'email' => 'Your verification session has expired. Please log in again.',
            ]);
        }

        return view('auth.verify-otp');
    }

    public function store(Request $request)
    {
        $request->validate([
            'code' => ['required', 'digits:6'],
        ]);

        $challenge = $this->pendingChallenge($request);

        if (!$challenge) {
            return redirect()->route('login')->withErrors([
                'email' => 'Your verification session has expired. Please log in again.',
            ]);
        }

        if ($challenge->attempts >= 5) {
            $challenge->delete();

            $request->session()->forget([
                'pending_login_user_id',
                'pending_login_challenge_id',
            ]);

            return redirect()->route('login')->withErrors([
                'email' => 'Too many verification attempts. Please log in again.',
            ]);
        }

        if (!Hash::check($request->code, $challenge->code_hash)) {
            $challenge->increment('attempts');

            if ($challenge->fresh()->attempts >= 5) {
                $challenge->delete();

                $request->session()->forget([
                    'pending_login_user_id',
                    'pending_login_challenge_id',
                ]);

                return redirect()->route('login')->withErrors([
                    'email' => 'Too many verification attempts. Please log in again.',
                ]);
            }

            return back()->withErrors([
                'code' => 'The verification code is incorrect.',
            ]);
        }

        $user = $challenge->user;
        $remember = (bool) $challenge->remember;
// Recheck account lockout before accepting the OTP.
if ($user->locked_until && $user->locked_until->isFuture()) {
    $challenge->delete();

    $request->session()->forget([
        'pending_login_user_id',
        'pending_login_challenge_id',
    ]);

    return redirect()->route('login')->withErrors([
        'email' => 'Your verification session is no longer valid. Please log in again.',
    ]);
}

        // Reset the escalating lockout only after password AND OTP succeed.
        $user->failed_login_attempts = 0;
        $user->failed_login_window_started_at = null;
        $user->locked_until = null;
        $user->lockout_level = 0;
        $user->save();

        $challenge->delete();

        $request->session()->forget([
            'pending_login_user_id',
            'pending_login_challenge_id',
        ]);

        Auth::login($user, $remember);

        $request->session()->regenerate();

        return redirect()->intended(route('dashboard'));
    }

    public function resend(Request $request)
    {
        $challenge = $this->pendingChallenge($request);

        if (!$challenge) {
            return redirect()->route('login')->withErrors([
                'email' => 'Your verification session has expired. Please log in again.',
            ]);
        }

        if (
            $challenge->resend_available_at &&
            $challenge->resend_available_at->isFuture()
        ) {
            return back()->withErrors([
                'code' => 'Please wait before requesting another code.',
            ]);
        }

        $code = (string) random_int(100000, 999999);

        $challenge->update([
            'code_hash' => Hash::make($code),
            'expires_at' => now()->addMinutes(5),
            'resend_available_at' => now()->addSeconds(60),
            'attempts' => 0,
        ]);

        try {
            $challenge->user->notify(new LoginOtpNotification($code));
        } catch (\Throwable $e) {
            report($e);

            return back()->withErrors([
                'code' => 'We could not send a new code. Please try again later.',
            ]);
        }

        return back()->with('status', 'A new verification code has been sent.');
    }
}