<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.user-login');
    }

    public function checkEmail(Request $request)
    {
        $email = $request->query('email', '');

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return response()->json(['exists' => false]);
        }

        $exists = User::where('email', $email)->exists();

        return response()->json(['exists' => $exists]);
    }

    protected function throttleKey(Request $request): string
    {
        return Str::transliterate(Str::lower($request->input('email')) . '|' . $request->ip());
    }

    /** Per-account key: not IP-based, so spoofed/rotated IPs don't reset it. */
    protected function emailKey(string $prefix, string $email): string
    {
        return $prefix . ':' . sha1(Str::lower(trim($email)));
    }

    /** At most 3 OTP emails per address per 15 minutes (stops inbox flooding). */
    protected function canSendOtpTo(string $email): bool
    {
        $key = $this->emailKey('otp-mail', $email);
        if (RateLimiter::tooManyAttempts($key, 3)) {
            return false;
        }
        RateLimiter::hit($key, 900);
        return true;
    }

    protected function sendOtpMail(string $email, string $name, string $otp, string $body, string $subject, string $mailSubject): void
    {
        try {
            Mail::send('emails.otp', compact('otp', 'name', 'body', 'subject'), function ($msg) use ($email, $mailSubject) {
                $msg->to($email)->subject($mailSubject);
            });
        } catch (\Exception $e) {
            \Log::error('Failed to send OTP email', ['error' => $e->getMessage()]);
        }
    }

    protected function newOtp(): string
    {
        return str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email', 'max:255'],
            'password' => ['required', 'min:8'],
            'password_confirmation' => ['nullable'],
            'name' => ['nullable', 'string', 'max:255'],
        ]);

        // Clear any stale OTP session to prevent bypass
        session()->forget(['otp_verified', 'otp_user_id', 'otp_signup']);

        $user = User::where('email', $credentials['email'])->first();

        // New email: ask for name + password confirmation first
        if (!$user && empty($credentials['name'])) {
            return back()
                ->withInput()
                ->with('show_name_field', true)
                ->with('info', 'We don\'t recognize this email. Please enter your name and confirm your password to create a new account.');
        }

        $key = $this->throttleKey($request);
        $accountKey = $this->emailKey('login-fail', $credentials['email']);

        if (RateLimiter::tooManyAttempts($key, 3) || RateLimiter::tooManyAttempts($accountKey, 10)) {
            $seconds = max(RateLimiter::availableIn($key), RateLimiter::availableIn($accountKey));
            return back()->withErrors([
                'email' => "Too many login attempts. Please try again in {$seconds} seconds.",
            ])->withInput();
        }

        if (!$user) {
            if (($credentials['password_confirmation'] ?? null) !== $credentials['password']) {
                return back()
                    ->withInput()
                    ->with('show_name_field', true)
                    ->withErrors(['password' => 'Password confirmation does not match.']);
            }
        } else {
            if (!Auth::attempt(['email' => $credentials['email'], 'password' => $credentials['password']], $request->filled('remember'))) {
                RateLimiter::hit($key, 300);
                RateLimiter::hit($accountKey, 900);
                return back()->withErrors([
                    'email' => 'The provided password is incorrect.',
                ])->withInput();
            }

            $user = Auth::user();
            // Never stay authenticated before the OTP step
            Auth::logout();

            if (!$user->is_active) {
                RateLimiter::hit($key, 300);
                return back()->withErrors([
                    'email' => 'Your account has been deactivated. Please contact the administrator.',
                ])->withInput();
            }
        }

        RateLimiter::clear($key);
        RateLimiter::clear($accountKey);

        if (!$this->canSendOtpTo($credentials['email'])) {
            return back()->withErrors([
                'email' => 'Too many verification codes requested for this email. Please try again in a few minutes.',
            ])->withInput();
        }

        $otp = $this->newOtp();

        if (!$user) {
            // Account is only created after the OTP proves the email is real (see verifyOTP)
            session(['otp_signup' => [
                'name'       => $credentials['name'],
                'email'      => $credentials['email'],
                'password'   => \Hash::make($credentials['password']),
                'otp'        => \Hash::make($otp),
                'expires_at' => now()->addMinutes(10)->timestamp,
            ]]);
            $name = $credentials['name'];
        } else {
            try {
                $user->otp_code = $otp;
                $user->otp_expires_at = now()->addMinutes(10);
                $user->save();
            } catch (\Exception $e) {
                \Log::error('Failed to save OTP', ['error' => $e->getMessage(), 'user_id' => $user->id]);
                return back()->withErrors(['email' => 'Failed to generate OTP. Please try again.'])->withInput();
            }
            session(['otp_user_id' => $user->id]);
            $name = $user->name;
        }

        $this->sendOtpMail($credentials['email'], $name, $otp,
            'Use the code below to complete your sign in. This code will expire in 10 minutes.',
            'Login Verification', 'Your OTP Code — Certificate Portal');

        return redirect()->route('otp.verify')->with('info', 'OTP code has been sent to your email.');
    }

    /** Identifier for the pending OTP session: an existing user id, or a signup email. */
    protected function otpSubject(): ?string
    {
        if ($id = session('otp_user_id')) {
            return 'user:' . $id;
        }
        if ($signup = session('otp_signup')) {
            return 'signup:' . sha1(Str::lower($signup['email']));
        }
        return null;
    }

    public function showOTPVerify()
    {
        $subject = $this->otpSubject();
        if (!$subject) {
            return redirect()->route('login');
        }

        $expiresAt = null;
        if ($signup = session('otp_signup')) {
            $expiresAt = \Carbon\Carbon::createFromTimestamp($signup['expires_at']);
        } elseif ($user = User::find(session('otp_user_id'))) {
            $expiresAt = $user->otp_expires_at;
        }

        $secondsLeft = $expiresAt ? max(0, (int) now()->diffInSeconds($expiresAt, false)) : 0;

        $resendKey = 'otp-resend:' . $subject;
        $resendSeconds = RateLimiter::tooManyAttempts($resendKey, 1) ? RateLimiter::availableIn($resendKey) : 0;

        return view('admin.otp-verify', compact('secondsLeft', 'resendSeconds'));
    }

    public function verifyOTP(Request $request)
    {
        $request->validate([
            'otp' => ['required', 'digits:6'],
        ]);

        $subject = $this->otpSubject();
        if (!$subject) {
            return redirect()->route('login')->with('error', 'Session expired. Please login again.');
        }

        // Max 5 attempts per pending login, keyed by account (not IP)
        $otpKey = 'otp-attempt:' . $subject;
        if (RateLimiter::tooManyAttempts($otpKey, 5)) {
            session()->forget(['otp_user_id', 'otp_signup', 'otp_verified']);
            return redirect()->route('login')
                ->with('error', 'Too many incorrect attempts. Please login again.');
        }

        $signup = session('otp_signup');
        $user = null;

        if ($signup) {
            $valid = $signup['expires_at'] > now()->timestamp && \Hash::check($request->otp, $signup['otp']);
            if ($valid) {
                if (User::where('email', $signup['email'])->exists()) {
                    session()->forget('otp_signup');
                    return redirect()->route('login')->with('error', 'This email is already registered. Please login.');
                }
                $user = User::create([
                    'name'      => $signup['name'],
                    'email'     => $signup['email'],
                    'password'  => $signup['password'], // already hashed
                    'is_active' => true,
                    'role'      => 'user',
                ]);
                \Log::info('New user registered after OTP', ['user_id' => $user->id]);
            }
        } else {
            $candidate = User::find(session('otp_user_id'));
            if (!$candidate) {
                return redirect()->route('login')->with('error', 'User not found. Please login again.');
            }
            if ($candidate->otp_code && hash_equals((string) $candidate->otp_code, $request->otp)
                && $candidate->otp_expires_at && $candidate->otp_expires_at > now()) {
                $user = $candidate;
                $user->otp_code = null;
                $user->otp_expires_at = null;
                $user->save();
            }
        }

        if (!$user) {
            RateLimiter::hit($otpKey, 600);
            $attemptsLeft = max(0, 5 - RateLimiter::attempts($otpKey));
            return back()->withErrors([
                'otp' => 'Invalid or expired OTP code. ' . $attemptsLeft . ' attempt(s) remaining.',
            ])->withInput();
        }

        RateLimiter::clear($otpKey);
        Auth::login($user);
        session()->forget(['otp_user_id', 'otp_signup']);
        $request->session()->regenerate();
        session(['otp_verified' => true]);

        if ($user->hasAdminAccess()) {
            return redirect()->route('admin.dashboard');
        }
        return redirect()->route('certificate.index')
            ->with('success', 'Welcome, ' . $user->name . '!');
    }

    public function resendOTP(Request $request)
    {
        $subject = $this->otpSubject();
        if (!$subject) {
            return redirect()->route('login');
        }

        // Cooldown: allow 1 resend per 5 minutes
        $resendKey = 'otp-resend:' . $subject;
        if (RateLimiter::tooManyAttempts($resendKey, 1)) {
            $minutes = ceil(RateLimiter::availableIn($resendKey) / 60);
            return redirect()->route('otp.verify')
                ->with('error', "Please wait {$minutes} minute(s) before requesting a new code.");
        }

        $signup = session('otp_signup');
        $user = $signup ? null : User::find(session('otp_user_id'));
        if (!$signup && !$user) {
            return redirect()->route('login');
        }
        $email = $signup['email'] ?? $user->email;

        if (!$this->canSendOtpTo($email)) {
            return redirect()->route('otp.verify')
                ->with('error', 'Too many verification codes requested. Please try again in a few minutes.');
        }
        RateLimiter::hit($resendKey, 300);

        $otp = $this->newOtp();
        if ($signup) {
            $signup['otp'] = \Hash::make($otp);
            $signup['expires_at'] = now()->addMinutes(10)->timestamp;
            session(['otp_signup' => $signup]);
        } else {
            $user->otp_code = $otp;
            $user->otp_expires_at = now()->addMinutes(10);
            $user->save();
        }

        $this->sendOtpMail($email, $signup['name'] ?? $user->name, $otp,
            'Use the code below to complete your sign in. This code will expire in 10 minutes.',
            'Login Verification', 'Your OTP Code — Certificate Portal');

        return redirect()->route('otp.verify')->with('info', 'OTP code has been resent to your email.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        session()->forget(['otp_user_id', 'otp_verified', 'otp_signup']);
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }

    // User Profile Methods
    public function showUserProfile()
    {
        $user = Auth::user();
        $stats = \App\Models\Certificate::where('email', $user->email)
            ->selectRaw("count(*) as total, sum(case when status = 'generated' then 1 else 0 end) as issued, sum(case when status in ('pending', 'approved') then 1 else 0 end) as in_review")
            ->first();
        return view('auth.user-profile', compact('user', 'stats'));
    }

    public function updateUserProfile(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
        ]);

        // Check if email is being changed
        if ($validated['email'] !== $user->email) {
            // Check if new email already exists
            $existingUser = \App\Models\User::where('email', $validated['email'])->first();
            if ($existingUser && $existingUser->id !== $user->id) {
                return back()->withErrors(['email' => 'This email is already registered.'])->withInput();
            }

            // Cap code generation per account and per target address
            $genKey = 'email-change-gen:' . $user->id;
            if (RateLimiter::tooManyAttempts($genKey, 3) || !$this->canSendOtpTo($validated['email'])) {
                return back()->withErrors(['email' => 'Too many verification codes requested. Please try again later.'])->withInput();
            }
            RateLimiter::hit($genKey, 900);

            // Store pending email change in session and send OTP
            $otp = $this->newOtp();
            
            try {
                // Save OTP to user record (using otp_code field temporarily)
                $user->otp_code = $otp;
                $user->otp_expires_at = now()->addMinutes(10);
                $user->save();
                
                // Store pending email and name in session
                session(['pending_email' => $validated['email']]);
                session(['pending_name' => $validated['name']]);
                session(['email_change_otp' => true]);
                
                \Log::info('Email Change OTP Generated', [
                    'user_id' => $user->id,
                    'new_email' => $validated['email'],
                ]);
            } catch (\Exception $e) {
                \Log::error('Failed to save Email Change OTP', [
                    'error' => $e->getMessage(),
                    'user_id' => $user->id,
                ]);
                return back()->withErrors(['email' => 'Failed to generate verification code. Please try again.'])->withInput();
            }

            // Send OTP to NEW email address
            try {
                Mail::send('emails.otp', [
                    'otp'     => $otp,
                    'name'    => $user->name,
                    'body'    => 'Use the code below to verify your new email address. This code will expire in 10 minutes.',
                    'subject' => 'Email Change Verification',
                ], function ($msg) use ($validated) {
                    $msg->to($validated['email'])->subject('Verify Your New Email — Certificate Portal');
                });
            } catch (\Exception $e) {
                \Log::error('Failed to send email change OTP', ['error' => $e->getMessage()]);
            }

            return redirect()->route('user.profile')
                ->with('email_changed', true)
                ->with('info', 'Verification code sent to ' . $validated['email'] . '. Please enter the code to complete the email change.');
        }

        // Only name changed, update directly
        $user->update(['name' => $validated['name']]);

        return redirect()->route('user.profile')
            ->with('success', 'Profile updated successfully!');
    }

    public function verifyEmailChange(Request $request)
    {
        $request->validate([
            'otp' => ['required', 'digits:6'],
        ]);

        $user = Auth::user();
        
        if (!session('email_change_otp') || !session('pending_email')) {
            return redirect()->route('user.profile')
                ->with('error', 'Email change session expired. Please try again.');
        }

        // Max 5 attempts per account per 10 minutes, then the pending change is discarded
        $attemptKey = 'email-change-attempt:' . $user->id;
        if (RateLimiter::tooManyAttempts($attemptKey, 5)) {
            $user->forceFill(['otp_code' => null, 'otp_expires_at' => null])->save();
            session()->forget(['pending_email', 'pending_name', 'email_change_otp']);
            return redirect()->route('user.profile')
                ->with('error', 'Too many incorrect attempts. Please request a new email change.');
        }

        // Verify OTP
        if ($user->otp_code && hash_equals((string) $user->otp_code, $request->otp)
            && $user->otp_expires_at && $user->otp_expires_at > now()) {
            RateLimiter::clear($attemptKey);
            if (User::where('email', session('pending_email'))->where('id', '!=', $user->id)->exists()) {
                session()->forget(['pending_email', 'pending_name', 'email_change_otp']);
                return redirect()->route('user.profile')->with('error', 'This email is already registered.');
            }
            // Clear OTP fields
            $user->otp_code = null;
            $user->otp_expires_at = null;
            $user->save();
            
            // Update email and name
            $user->update([
                'name' => session('pending_name'),
                'email' => session('pending_email'),
            ]);
            
            // Clear session
            session()->forget('pending_email');
            session()->forget('pending_name');
            session()->forget('email_change_otp');
            
            // Re-verify OTP for continued login
            session(['otp_verified' => true]);

            return redirect()->route('user.profile')
                ->with('success', 'Email address updated successfully!');
        }

        RateLimiter::hit($attemptKey, 600);
        return back()->withErrors(['otp' => 'Invalid or expired verification code.'])->withInput();
    }

    public function updateUserPassword(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'current_password' => ['required'],
            'new_password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        if (!\Hash::check($validated['current_password'], $user->password)) {
            return back()->withErrors([
                'current_password' => 'Current password is incorrect.',
            ])->withInput();
        }

        $user->update([
            'password' => \Hash::make($validated['new_password']),
        ]);

        return redirect()->route('user.profile')
            ->with('success', 'Password updated successfully!');
    }
}
