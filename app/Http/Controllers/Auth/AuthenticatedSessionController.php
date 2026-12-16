<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\LoginChallenge;
use App\Notifications\LoginOtpNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class AuthenticatedSessionController extends Controller
{
    public function create()
    {
        return view('auth.login');
    }

    public function store(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $email = Str::lower($credentials['email']);
        $ipKey = 'login-ip:' . $request->ip();

        if (RateLimiter::tooManyAttempts($ipKey, 20)) {
            return back()->withErrors([
                'email' => 'Too many login attempts. Please try again later.',
            ])->onlyInput('email');
        }

        RateLimiter::hit($ipKey, 300);

        $user = User::where('email', $email)->first();

        if (!$user) {
            return back()->withErrors([
                'email' => 'The supplied credentials are incorrect or temporarily unavailable.',
            ])->onlyInput('email');
        }

        // Check whether the account is already locked.
        if ($user->locked_until && $user->locked_until->isFuture()) {
            $remainingSeconds = now()->diffInSeconds($user->locked_until);
            $remainingMinutes = max(1, (int) ceil($remainingSeconds / 60));

            return back()->withErrors([
                'email' => "Your account is temporarily locked due to too many failed login attempts. Please try again in approximately {$remainingMinutes} minutes.",
            ])->onlyInput('email');
        }

        // Check the submitted password.
        if (!Hash::check($credentials['password'], $user->password)) {
            $now = now();

            // Start a new five-minute failed-login window when necessary.
            if (
                !$user->failed_login_window_started_at ||
                $user->failed_login_window_started_at->lt(
                    $now->copy()->subMinutes(5)
                )
            ) {
                $user->failed_login_attempts = 0;
                $user->failed_login_window_started_at = $now;
            }

            $user->failed_login_attempts++;

            // Lock the account after five failed attempts.
            if ($user->failed_login_attempts >= 5) {
                $level = (int) $user->lockout_level;
                $minutes = 30 * (2 ** min($level, 10));

                $user->locked_until = $now->copy()->addMinutes($minutes);
                $user->lockout_level = min($level + 1, 11);

                $user->failed_login_attempts = 0;
                $user->failed_login_window_started_at = null;
            }

            $user->save();

            // Display the lockout message immediately after the fifth failure.
            if ($user->locked_until && $user->locked_until->isFuture()) {
                $remainingSeconds = now()->diffInSeconds($user->locked_until);
                $remainingMinutes = max(1, (int) ceil($remainingSeconds / 60));

                return back()->withErrors([
                    'email' => "Your account has been temporarily locked. Please try again in approximately {$remainingMinutes} minutes.",
                ])->onlyInput('email');
            }

            return back()->withErrors([
                'email' => 'The supplied credentials are incorrect.',
            ])->onlyInput('email');
        }

        // Failed-login counters are reset only after successful OTP verification.

        $code = (string) random_int(100000, 999999);

        $request->session()->regenerate();

        $challenge = LoginChallenge::updateOrCreate(
            ['user_id' => $user->id],
            [
                'code_hash' => Hash::make($code),
                'session_hash' => hash(
                    'sha256',
                    $request->session()->getId()
                ),
                'expires_at' => now()->addMinutes(5),
                'resend_available_at' => now()->addSeconds(60),
                'attempts' => 0,
                'remember' => $request->boolean('remember'),
            ]
        );

        $request->session()->put([
            'pending_login_user_id' => $user->id,
            'pending_login_challenge_id' => $challenge->id,
        ]);

        try {
            $user->notify(new LoginOtpNotification($code));
        } catch (\Throwable $e) {
            $challenge->delete();

            $request->session()->forget([
                'pending_login_user_id',
                'pending_login_challenge_id',
            ]);

            report($e);

            return back()->withErrors([
                'email' => 'Unable to send the verification email. Please try again later.',
            ])->onlyInput('email');
        }

        return redirect()->route('login.otp')
            ->with('status', 'A verification code has been sent to your email.');
    }

    public function destroy(Request $request)
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}