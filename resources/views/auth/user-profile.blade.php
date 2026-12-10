@extends('layouts.user-layout')

@section('title', 'My Profile')

@section('content')
<style>
    .pf { max-width: 1040px; margin: 0 auto; padding: 40px 24px 80px; }

    /* Header */
    .pf-head { display: flex; align-items: center; gap: 18px; margin-bottom: 32px; animation: pf-rise 0.5s cubic-bezier(0.22,1,0.36,1) both; }
    .pf-avatar {
        width: 64px; height: 64px; flex-shrink: 0; border-radius: 20px;
        display: flex; align-items: center; justify-content: center;
        background: linear-gradient(135deg, #3478F6, #1A54C4); color: #fff;
        font-family: 'Fraunces', serif; font-size: 28px; text-transform: uppercase;
        box-shadow: 0 10px 24px rgba(52,120,246,0.25);
    }
    .pf-head-text { min-width: 0; }
    .pf-eyebrow { font-size: 11px; font-weight: 600; letter-spacing: 0.08em; text-transform: uppercase; color: var(--ink-muted); }
    .pf-name { font-family: 'Fraunces', serif; font-size: 30px; font-weight: 400; color: var(--ink); line-height: 1.15; margin: 2px 0; overflow-wrap: anywhere; }
    .pf-email { font-size: 14px; color: var(--ink-muted); overflow-wrap: anywhere; }

    /* Layout */
    .pf-grid { display: grid; grid-template-columns: 280px minmax(0, 1fr); gap: 24px; align-items: start; }
    .pf-side { position: sticky; top: 88px; display: flex; flex-direction: column; gap: 16px; }
    .pf-main { display: flex; flex-direction: column; gap: 20px; }

    .pf-card {
        background: var(--card); border: 1px solid rgba(0,0,0,0.07); border-radius: 18px;
        animation: pf-rise 0.5s cubic-bezier(0.22,1,0.36,1) both;
    }
    [data-theme="dark"] .pf-card { border-color: rgba(255,255,255,0.08); }
    .pf-side .pf-card:nth-child(2), .pf-main .pf-card:nth-child(2) { animation-delay: 0.06s; }
    .pf-main .pf-card:nth-child(3) { animation-delay: 0.12s; }

    /* Sidebar: stats + links */
    .pf-stats { display: grid; grid-template-columns: repeat(3, 1fr); padding: 18px 8px; }
    .pf-stat { text-align: center; padding: 0 6px; }
    .pf-stat + .pf-stat { border-left: 1px solid rgba(0,0,0,0.06); }
    [data-theme="dark"] .pf-stat + .pf-stat { border-color: rgba(255,255,255,0.08); }
    .pf-stat-num { font-family: 'Fraunces', serif; font-size: 24px; color: var(--ink); line-height: 1.1; }
    .pf-stat-label { margin-top: 4px; font-size: 11px; color: var(--ink-muted); }
    .pf-meta { padding: 0 20px 18px; font-size: 12.5px; color: var(--ink-muted); text-align: center; }

    .pf-links { padding: 8px; }
    .pf-link {
        display: flex; align-items: center; gap: 12px; padding: 11px 12px; border-radius: 12px;
        font-size: 14px; font-weight: 500; color: var(--ink); text-decoration: none;
        background: none; border: none; width: 100%; cursor: pointer; font-family: inherit; text-align: left;
        transition: background 0.15s;
    }
    .pf-link:hover { background: var(--surface); }
    .pf-link svg { width: 18px; height: 18px; color: var(--ink-muted); flex-shrink: 0; }
    .pf-link .chev { margin-left: auto; width: 15px; height: 15px; }
    .pf-link.danger, .pf-link.danger svg { color: var(--danger, #C0392B); }

    /* Sections */
    .pf-sec-head { display: flex; align-items: flex-start; gap: 14px; padding: 22px 24px 0; }
    .pf-sec-icon { width: 38px; height: 38px; flex-shrink: 0; border-radius: 11px; display: flex; align-items: center; justify-content: center; background: rgba(52,120,246,0.1); color: #3478F6; }
    .pf-sec-icon svg { width: 18px; height: 18px; }
    .pf-sec-title { font-size: 16px; font-weight: 600; color: var(--ink); }
    .pf-sec-desc { font-size: 13px; color: var(--ink-muted); margin-top: 2px; }
    .pf-sec-body { padding: 20px 24px 4px; }
    .pf-row { display: grid; grid-template-columns: 1fr 1fr; gap: 0 16px; }
    .pf-sec-foot {
        display: flex; justify-content: flex-end; align-items: center; gap: 12px;
        padding: 14px 24px; margin-top: 8px;
        border-top: 1px solid rgba(0,0,0,0.06); background: rgba(0,0,0,0.015);
        border-radius: 0 0 18px 18px;
    }
    [data-theme="dark"] .pf-sec-foot { border-color: rgba(255,255,255,0.06); background: rgba(255,255,255,0.02); }
    .pf-sec-foot .note { margin-right: auto; font-size: 12.5px; color: var(--ink-muted); }

    /* Fields */
    .p-field { margin-bottom: 18px; }
    .p-label { display: block; font-size: 12px; font-weight: 600; color: var(--ink-mid); margin-bottom: 7px; }
    .p-input {
        width: 100%; box-sizing: border-box; padding: 11px 14px;
        font-family: 'Geist', sans-serif; font-size: 14px; color: var(--ink);
        background: var(--surface); border: 1.5px solid transparent; border-radius: 11px; outline: none;
        transition: border-color 0.18s, background 0.18s, box-shadow 0.18s;
    }
    .p-input:focus { background: var(--card); border-color: #3478F6; box-shadow: 0 0 0 4px rgba(52,120,246,0.12); }
    .p-field:focus-within .p-label { color: #3478F6; }
    .p-hint { font-size: 12px; color: var(--ink-muted); margin-top: 6px; }
    .p-hint.info { color: #3478F6; }
    .p-pw-wrap { position: relative; }
    .p-input.pw-input { padding-right: 44px; }
    .p-pw-toggle { position: absolute; right: 6px; top: 50%; transform: translateY(-50%); width: 34px; height: 34px; border: none; background: none; border-radius: 8px; color: var(--ink-muted); cursor: pointer; display: flex; align-items: center; justify-content: center; }
    .p-pw-toggle:hover { background: rgba(0,0,0,0.05); color: var(--ink); }
    .p-pw-toggle svg { width: 17px; height: 17px; }

    .p-btn {
        display: inline-flex; align-items: center; gap: 8px; padding: 10px 18px;
        font-family: 'Geist', sans-serif; font-size: 14px; font-weight: 600; color: #fff;
        background: #3478F6; border: none; border-radius: 11px; cursor: pointer;
        transition: background 0.15s, transform 0.15s;
    }
    .p-btn:hover { background: #2563EB; }
    .p-btn:active { transform: scale(0.97); }
    .p-btn svg { width: 16px; height: 16px; }

    /* Email OTP */
    .p-otp-card { margin: 4px 0 18px; padding: 18px; border-radius: 14px; background: rgba(52,120,246,0.06); border: 1px solid rgba(52,120,246,0.18); }
    .p-otp-title { font-size: 14px; font-weight: 600; color: var(--ink); }
    .p-otp-sub { font-size: 13px; color: var(--ink-muted); margin: 2px 0 14px; overflow-wrap: anywhere; }

    /* Alerts */
    .p-alert { display: flex; gap: 10px; align-items: flex-start; padding: 13px 16px; border-radius: 14px; font-size: 14px; margin-bottom: 20px; animation: pf-rise 0.4s cubic-bezier(0.22,1,0.36,1) both; }
    .p-alert svg { width: 18px; height: 18px; flex-shrink: 0; margin-top: 1px; }
    .p-alert ul { margin: 0; padding-left: 16px; }
    .p-alert.success { background: rgba(52,199,89,0.1); color: #1F7A3A; }
    .p-alert.info { background: rgba(52,120,246,0.08); color: #1A54C4; }
    .p-alert.error { background: rgba(192,57,43,0.08); color: #A93226; }

    @keyframes pf-rise { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: none; } }
    @media (prefers-reduced-motion: reduce) { .pf-head, .pf-card, .p-alert { animation: none; } }

    @media (max-width: 860px) {
        .pf-grid { grid-template-columns: minmax(0, 1fr); }
        .pf-side { position: static; }
        .pf-side .pf-links { display: none; } /* bottom nav covers these on mobile */
    }
    @media (max-width: 560px) {
        .pf { padding: 24px 16px 60px; }
        .pf-head { gap: 14px; margin-bottom: 22px; }
        .pf-avatar { width: 54px; height: 54px; border-radius: 16px; font-size: 24px; }
        .pf-name { font-size: 24px; }
        .pf-row { grid-template-columns: minmax(0, 1fr); }
        .pf-sec-head { padding: 18px 18px 0; }
        .pf-sec-body { padding: 18px 18px 2px; }
        .pf-sec-foot { padding: 12px 18px; flex-wrap: wrap; }
        .pf-sec-foot .note { flex-basis: 100%; }
        .pf-sec-foot .p-btn { width: 100%; justify-content: center; }
    }
</style>

<div class="pf">

    <header class="pf-head">
        <div class="pf-avatar" aria-hidden="true">{{ mb_substr($user->name, 0, 1) }}</div>
        <div class="pf-head-text">
            <p class="pf-eyebrow">My account</p>
            <h1 class="pf-name">{{ $user->name }}</h1>
            <p class="pf-email">{{ $user->email }}</p>
        </div>
    </header>

    @if(session('success'))
    <div class="p-alert success">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
        <span>{{ session('success') }}</span>
    </div>
    @endif

    @if(session('info'))
    <div class="p-alert info">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
        <span>{{ session('info') }}</span>
    </div>
    @endif

    @if($errors->any())
    <div class="p-alert error">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
        <ul>@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
    </div>
    @endif

    <div class="pf-grid">

        {{-- Sidebar --}}
        <aside class="pf-side">
            <div class="pf-card">
                <div class="pf-stats">
                    <div class="pf-stat">
                        <div class="pf-stat-num">{{ (int) ($stats->total ?? 0) }}</div>
                        <div class="pf-stat-label">Claims</div>
                    </div>
                    <div class="pf-stat">
                        <div class="pf-stat-num">{{ (int) ($stats->issued ?? 0) }}</div>
                        <div class="pf-stat-label">Issued</div>
                    </div>
                    <div class="pf-stat">
                        <div class="pf-stat-num">{{ (int) ($stats->in_review ?? 0) }}</div>
                        <div class="pf-stat-label">In review</div>
                    </div>
                </div>
                <p class="pf-meta">Member since {{ $user->created_at->format('d M Y') }}</p>
            </div>

            <nav class="pf-card pf-links" aria-label="Account">
                <a href="{{ route('certificate.participant-dashboard') }}" class="pf-link">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                    My certificates
                    <svg class="chev" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"/></svg>
                </a>
                <a href="{{ route('certificate.track') }}" class="pf-link">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                    Track a claim
                    <svg class="chev" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"/></svg>
                </a>
                <form method="POST" action="{{ route('logout') }}" style="margin:0;">
                    @csrf
                    <button type="submit" class="pf-link danger">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                        Log out
                    </button>
                </form>
            </nav>
        </aside>

        <div class="pf-main">

            {{-- Personal information --}}
            <section class="pf-card">
                <div class="pf-sec-head">
                    <div class="pf-sec-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg></div>
                    <div>
                        <h2 class="pf-sec-title">Personal information</h2>
                        <p class="pf-sec-desc">Your name is printed on every certificate you receive.</p>
                    </div>
                </div>
                <form method="POST" action="{{ route('user.profile.update') }}">
                    @csrf
                    @method('PUT')
                    <div class="pf-sec-body">
                        <div class="pf-row">
                            <div class="p-field">
                                <label for="name" class="p-label">Full name</label>
                                <input type="text" name="name" id="name" class="p-input" value="{{ old('name', $user->name) }}" placeholder="e.g. John Smith" required>
                            </div>
                            <div class="p-field">
                                <label for="email" class="p-label">Email address</label>
                                <input type="email" name="email" id="email" class="p-input" value="{{ old('email', $user->email) }}" required>
                                @if(session('email_changed'))
                                    <p class="p-hint info">Code sent to your new email. Enter it below to finish.</p>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="pf-sec-foot">
                        <span class="note">Changing your email needs a code from the new address.</span>
                        <button type="submit" class="p-btn">Save changes</button>
                    </div>
                </form>

                @if(session('email_changed'))
                <div class="pf-sec-body" style="padding-top:4px;">
                    <div class="p-otp-card">
                        <p class="p-otp-title">Verify new email</p>
                        <p class="p-otp-sub">Enter the 6-digit code sent to <strong>{{ session('pending_email') }}</strong></p>
                        <form method="POST" action="{{ route('user.profile.verify-email') }}">
                            @csrf
                            @include('partials.otp-boxes')
                        </form>
                    </div>
                </div>
                @endif
            </section>

            {{-- Password --}}
            <section class="pf-card">
                <div class="pf-sec-head">
                    <div class="pf-sec-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg></div>
                    <div>
                        <h2 class="pf-sec-title">Password</h2>
                        <p class="pf-sec-desc">Use at least 8 characters you don’t use anywhere else.</p>
                    </div>
                </div>
                <form method="POST" action="{{ route('user.password.update') }}">
                    @csrf
                    @method('PUT')
                    <div class="pf-sec-body">
                    <div class="p-field">
                        <label for="current_password" class="p-label">Current password</label>
                        <div class="p-pw-wrap">
                            <input type="password" name="current_password" id="current_password" class="p-input pw-input" placeholder="Enter current password" required>
                            <button type="button" class="p-pw-toggle" onclick="togglePw('current_password', this)" aria-label="Show password"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg></button>
                        </div>
                    </div>
                        <div class="pf-row">
                    <div class="p-field">
                        <label for="new_password" class="p-label">New password</label>
                        <div class="p-pw-wrap">
                            <input type="password" name="new_password" id="new_password" class="p-input pw-input" placeholder="Min. 8 characters" required minlength="8">
                            <button type="button" class="p-pw-toggle" onclick="togglePw('new_password', this)" aria-label="Show password"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg></button>
                        </div>
                    </div>
                    <div class="p-field">
                        <label for="new_password_confirmation" class="p-label">Confirm new password</label>
                        <div class="p-pw-wrap">
                            <input type="password" name="new_password_confirmation" id="new_password_confirmation" class="p-input pw-input" placeholder="Re-enter new password" required>
                            <button type="button" class="p-pw-toggle" onclick="togglePw('new_password_confirmation', this)" aria-label="Show password"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg></button>
                        </div>
                    </div>
                        </div>
                    </div>
                    <div class="pf-sec-foot">
                        <button type="submit" class="p-btn">Update password</button>
                    </div>
                </form>
            </section>

        </div>
    </div>
</div>

<script>

function togglePw(id, btn) {
    const input = document.getElementById(id);
    const isHidden = input.type === 'password';
    input.type = isHidden ? 'text' : 'password';
    btn.querySelector('svg').innerHTML = isHidden
        ? '<path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/>'
        : '<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>';
}
</script>
@endsection
