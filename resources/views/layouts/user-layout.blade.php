<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="description" content="Certificate Claim System - Claim and verify your certificates easily">
    <meta name="keywords" content="certificate, verification, claim, event, training">
    <meta name="robots" content="index, follow">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Certificate Claim System')</title>
    <link rel="icon" type="image/png" href="https://r2.fivemanage.com/eMY1LhlRUcWrX4POpj5V0/kepin/logo_certif.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,300;0,9..144,500;1,9..144,300&family=Geist:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --ink:        #131210;
            --ink-mid:    #4A4740;
            --ink-muted:  #8A877F;
            --ink-faint:  #C5C2BB;
            --surface:    #F5F2EC;
            --card:       #FDFCFA;
            --accent:     #3478F6;
            --accent-lt:  #EBF2FF;
            --accent-mid: #2563EB;
            --danger:     #8C2C1A;
            --danger-lt:  #F9EDE9;
            --radius-sm:  6px;
            --radius-md:  12px;
            --radius-lg:  18px;
        }

        [data-theme="dark"] {
            --ink:        #F5F2EC;
            --ink-mid:    #C5C2BB;
            --ink-muted:  #8A877F;
            --ink-faint:  #4A4740;
            --surface:    #1C1C1E;
            --card:       #2C2C2E;
            --accent:     #3478F6;
            --accent-lt:  #1A3A6B;
            --accent-mid:  #60A5FA;
            --danger:     #FF6B6B;
            --danger-lt:  #8C2C1A;
        }

        body {
            font-family: 'Geist', sans-serif;
            background-color: var(--surface);
            color: var(--ink);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            transition: background-color 0.3s, color 0.3s;
        }

        /* ── NAV ── */
        .nav-bar {
            position: sticky;
            top: 0;
            z-index: 200;
            background: var(--card);
            border-bottom: 1px solid rgba(0,0,0,0.06);
        }

        .nav-inner {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 64px;
        }

        /* Logo */
        .nav-logo {
            font-family: 'Fraunces', serif;
            font-size: 20px;
            font-weight: 500;
            color: var(--ink);
            letter-spacing: -0.01em;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 10px;
            flex-shrink: 0;
        }

        .nav-logo img {
            width: 38px;
            height: 38px;
            object-fit: contain;
            border-radius: 8px;
        }

        /* Desktop links */
        .nav-links {
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .nav-link {
            font-size: 13.5px;
            font-weight: 500;
            color: var(--ink-muted);
            text-decoration: none;
            padding: 6px 12px;
            border-radius: var(--radius-sm);
            transition: color 0.15s, background 0.15s;
            position: relative;
            white-space: nowrap;
        }

        .nav-link:hover {
            color: var(--ink);
            background: rgba(0,0,0,0.04);
        }

        .nav-link.active {
            color: var(--ink);
            background: var(--accent-lt);
        }

        .nav-link.active::after {
            content: '';
            position: absolute;
            bottom: -1px;
            left: 12px;
            right: 12px;
            height: 2px;
            background: var(--accent);
            border-radius: 2px 2px 0 0;
        }

        /* Dark mode nav active */
        [data-theme="dark"] .nav-link.active {
            background: rgba(52,120,246,0.15);
            color: #3478F6;
        }

        /* Nav right group */
        .nav-right {
            display: flex;
            align-items: center;
            gap: 6px;
            flex-shrink: 0;
        }

        /* User dropdown */
        .user-dropdown {
            position: relative;
        }
        .user-dropdown-btn {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 6px 12px;
            border: 1px solid rgba(0,0,0,0.08);
            border-radius: var(--radius-sm);
            background: transparent;
            cursor: pointer;
            font-size: 13px;
            font-weight: 500;
            color: var(--ink-mid);
            transition: background 0.15s, color 0.15s;
        }
        .user-dropdown-btn:hover {
            background: rgba(0,0,0,0.04);
            color: var(--ink);
        }
        .user-dropdown-btn svg {
            width: 16px;
            height: 16px;
        }
        .user-dropdown-menu {
            position: absolute;
            top: 100%;
            right: 0;
            margin-top: 8px;
            background: var(--card);
            border: 1px solid rgba(0,0,0,0.08);
            border-radius: var(--radius-md);
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            min-width: 180px;
            display: none;
            flex-direction: column;
            z-index: 300;
        }
        .user-dropdown-menu.show {
            display: flex;
        }
        .user-dropdown-menu a,
        .user-dropdown-menu button {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 14px;
            font-size: 13px;
            font-weight: 500;
            color: var(--ink-mid);
            text-decoration: none;
            background: none;
            border: none;
            cursor: pointer;
            text-align: left;
            transition: background 0.15s, color 0.15s;
        }
        .user-dropdown-menu a:hover,
        .user-dropdown-menu button:hover {
            background: rgba(0,0,0,0.04);
            color: var(--ink);
        }
        .user-dropdown-menu a:first-child {
            border-radius: var(--radius-md) var(--radius-md) 0 0;
        }
        .user-dropdown-menu form:last-child button {
            border-radius: 0 0 var(--radius-md) var(--radius-md);
            width: 100%;
        }
        .user-dropdown-menu svg {
            width: 16px;
            height: 16px;
            flex-shrink: 0;
        }
        .user-dropdown-divider {
            height: 1px;
            background: rgba(0,0,0,0.06);
            margin: 4px 0;
        }

        /* Login button */
        .login-btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 16px;
            background: var(--accent);
            color: #fff;
            font-size: 13px;
            font-weight: 500;
            text-decoration: none;
            border-radius: var(--radius-sm);
            transition: background 0.15s, transform 0.1s;
        }
        .login-btn:hover {
            background: #2563EB;
        }
        .login-btn svg {
            width: 16px;
            height: 16px;
        }

        /* Theme toggle */
        .theme-toggle {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 38px;
            height: 38px;
            border: 1px solid rgba(0,0,0,0.08);
            border-radius: var(--radius-sm);
            background: transparent;
            cursor: pointer;
            color: var(--ink-mid);
            transition: background 0.15s, color 0.15s;
            flex-shrink: 0;
        }

        .theme-toggle:hover {
            background: rgba(0,0,0,0.04);
            color: var(--ink);
        }

        .theme-toggle:active {
            background: rgba(0,0,0,0.08);
            transform: scale(0.96);
        }

        [data-theme="dark"] .theme-toggle:hover {
            background: rgba(255,255,255,0.1);
            color: #F5F2EC;
        }

        [data-theme="dark"] .theme-toggle:active {
            background: rgba(255,255,255,0.15);
        }

        .theme-toggle svg {
            width: 18px;
            height: 18px;
        }

        /* Content grow */
        .content-wrap {
            flex: 1;
        }

        /* ── RESPONSIVE ── */
        @media (max-width: 768px) {
            .nav-inner {
                padding: 0 20px;
                height: 56px;
            }

            .nav-links,
            .user-dropdown,
            .login-btn {
                display: none; /* covered by bottom nav */
            }
        }

        @media (max-width: 400px) {
            .nav-logo span {
                display: none; /* icon only on very small screens */
            }
        }

        /* ── FOOTER ── */
        .footer {
            background: var(--card);
            border-top: 1px solid rgba(0,0,0,0.06);
            padding: 40px 24px 28px;
        }
        .footer-inner { max-width: 1200px; margin: 0 auto; }
        .footer-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 32px;
            flex-wrap: wrap;
            padding-bottom: 28px;
            border-bottom: 1px solid rgba(0,0,0,0.06);
        }
        .footer-brand { display: flex; align-items: center; gap: 14px; }
        .footer-brand img { width: 44px; height: 44px; object-fit: contain; }
        .footer-title {
            font-family: 'Fraunces', serif;
            font-size: 18px;
            font-weight: 500;
            letter-spacing: -0.01em;
            color: var(--ink);
        }
        .footer-tagline { margin-top: 2px; font-size: 13px; color: var(--ink-muted); }
        .footer-partners { display: flex; align-items: center; gap: 18px; }
        .footer-label {
            font-size: 11px;
            font-weight: 500;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: var(--ink-muted);
        }
        .footer-logos { display: flex; align-items: center; gap: 10px; }
        .footer-logos img { height: 48px; width: auto; display: block; transition: transform 0.2s; }
        .footer-logos img:hover { transform: translateY(-2px); }
        .footer-org { font-family: 'Fraunces', serif; font-size: 17px; font-weight: 500; color: var(--ink); letter-spacing: 0.02em; }
        .footer-bottom {
            padding-top: 20px;
            font-size: 12.5px;
            color: var(--ink-muted);
            text-align: center;
        }
        [data-theme="dark"] .footer,
        [data-theme="dark"] .footer-top { border-color: rgba(255,255,255,0.08); }

        @media (max-width: 768px) {
            .footer { padding: 32px 20px 24px; }
            .footer-top { flex-direction: column; align-items: flex-start; gap: 24px; }
            .footer-partners { flex-direction: column; align-items: flex-start; gap: 10px; }
        }

        /* ── MOBILE BOTTOM NAV ── */
        .bottom-nav, .bn-sheet, .bn-backdrop { display: none; }

        @media (max-width: 768px) {
            .bottom-nav {
                display: flex;
                position: fixed;
                left: 12px;
                right: 12px;
                bottom: calc(12px + env(safe-area-inset-bottom));
                z-index: 250;
                gap: 4px;
                padding: 6px;
                background: color-mix(in srgb, var(--card) 86%, transparent);
                -webkit-backdrop-filter: blur(18px) saturate(180%);
                backdrop-filter: blur(18px) saturate(180%);
                border: 1px solid rgba(0,0,0,0.06);
                border-radius: 22px;
                box-shadow: 0 10px 30px rgba(0,0,0,0.12), 0 2px 6px rgba(0,0,0,0.05);
                transition: transform 0.4s cubic-bezier(0.32,0.72,0,1), opacity 0.3s;
            }
            .bottom-nav.hide { transform: translateY(calc(100% + 28px)); opacity: 0; }

            .footer { padding-bottom: calc(110px + env(safe-area-inset-bottom)); }

        }

        .bn-item {
            flex: 1;
            min-width: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 3px;
            padding: 8px 2px 7px;
            border: none;
            border-radius: 16px;
            background: transparent;
            font-family: inherit;
            font-size: 10.5px;
            font-weight: 500;
            letter-spacing: 0.01em;
            color: var(--ink-muted);
            text-decoration: none;
            cursor: pointer;
            -webkit-tap-highlight-color: transparent;
            transition: color 0.25s, background-color 0.25s, transform 0.15s;
        }
        .bn-item span { white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 100%; }
        .bn-item svg { width: 22px; height: 22px; transition: transform 0.35s cubic-bezier(0.34,1.56,0.64,1); }
        .bn-item:active { transform: scale(0.92); }
        .bn-item.active { color: var(--accent); background: var(--accent-lt); }
        .bn-item.active svg { transform: translateY(-1px) scale(1.08); }

        @media (max-width: 768px) {
            .bn-backdrop {
                display: block;
                position: fixed;
                inset: 0;
                z-index: 290;
                background: rgba(0,0,0,0.35);
                opacity: 0;
                pointer-events: none;
                transition: opacity 0.3s;
            }
            .bn-sheet {
                display: flex;
                flex-direction: column;
                gap: 4px;
                position: fixed;
                left: 0;
                right: 0;
                bottom: 0;
                z-index: 300;
                padding: 10px 16px calc(20px + env(safe-area-inset-bottom));
                background: var(--card);
                border-radius: 24px 24px 0 0;
                box-shadow: 0 -10px 40px rgba(0,0,0,0.15);
                transform: translateY(100%);
                visibility: hidden;
                transition: transform 0.45s cubic-bezier(0.32,0.72,0,1), visibility 0s 0.45s;
            }
            body.sheet-open .bn-backdrop { opacity: 1; pointer-events: auto; }
            body.sheet-open .bn-sheet { transform: translateY(0); visibility: visible; transition-delay: 0s; }
        }
        .bn-sheet-user { padding: 2px 14px 10px; font-size: 13px; color: var(--ink-muted); overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
        .bn-handle { width: 40px; height: 4px; border-radius: 4px; background: var(--ink-faint); margin: 0 auto 10px; }
        .bn-sheet-link {
            display: flex;
            align-items: center;
            gap: 12px;
            width: 100%;
            padding: 13px 14px;
            border: none;
            border-radius: 14px;
            background: transparent;
            font-family: inherit;
            font-size: 15px;
            font-weight: 500;
            color: var(--ink-mid);
            text-decoration: none;
            cursor: pointer;
            transition: background-color 0.2s, color 0.2s;
        }
        .bn-sheet-link svg { width: 20px; height: 20px; flex-shrink: 0; }
        .bn-sheet-link:active { background: rgba(0,0,0,0.05); }
        .bn-sheet-link.active { color: var(--accent); background: var(--accent-lt); }
        .bn-sheet-link.danger { color: var(--danger); }
        .bn-sheet-search {
            width: 100%;
            margin-bottom: 6px;
            padding: 12px 14px;
            font-size: 15px;
            font-family: inherit;
            color: var(--ink);
            background: rgba(0,0,0,0.05);
            border: 1px solid rgba(0,0,0,0.06);
            border-radius: 14px;
            outline: none;
        }
        .bn-sheet-search:focus { border-color: var(--accent); }

        @media (prefers-reduced-motion: reduce) {
            .bottom-nav, .bn-item, .bn-item svg, .bn-sheet, .bn-backdrop { transition: none; }
        }
        [data-theme="dark"] .bottom-nav { border-color: rgba(255,255,255,0.08); box-shadow: 0 10px 30px rgba(0,0,0,0.45); }
    </style>
</head>
<body>

    <!-- Navigation -->
    <nav class="nav-bar">
        <div class="nav-inner">

            <!-- Logo -->
            <a href="{{ route('certificate.index') }}" class="nav-logo">
                <img src="https://r2.fivemanage.com/eMY1LhlRUcWrX4POpj5V0/kepin/logo_certif.png" alt="Logo">
                <span>Certificate Claim</span>
            </a>

            <!-- Desktop links -->
            <div class="nav-links">
                <a href="{{ route('certificate.index') }}"
                   class="nav-link {{ request()->routeIs('certificate.index') ? 'active' : '' }}">
                    Events
                </a>
                <a href="{{ route('certificate.track') }}"
                   class="nav-link {{ request()->routeIs('certificate.track') ? 'active' : '' }}">
                    Track Status
                </a>
                @if(auth()->check() && (auth()->user()->role === 'admin' || auth()->user()->role === 'superadmin'))
                <a href="{{ route('admin.dashboard') }}"
                   class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    Admin
                </a>
                @endif
            </div>

            <!-- Right side controls -->
            <div class="nav-right">
                <!-- Theme toggle -->
                <button class="theme-toggle" id="themeToggle" aria-label="Toggle dark mode">
                    <svg class="icon-sun" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="5"/><line x1="12" y1="1" x2="12" y2="3"/><line x1="12" y1="21" x2="12" y2="23"/><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"/><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"/><line x1="1" y1="12" x2="3" y2="12"/><line x1="21" y1="12" x2="23" y2="12"/><line x1="4.22" y1="19.78" x2="5.64" y2="18.36"/><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"/>
                    </svg>
                    <svg class="icon-moon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display:none">
                        <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/>
                    </svg>
                </button>

                <!-- User Auth -->
                @if(auth()->check())
                <div class="user-dropdown" id="userDropdown">
                    <button class="user-dropdown-btn" onclick="toggleUserDropdown()">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                            <circle cx="12" cy="7" r="4"/>
                        </svg>
                        <span>{{ auth()->user()->name ?? auth()->user()->email }}</span>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width:14px;height:14px;margin-left:-2px;">
                            <polyline points="6 9 12 15 18 9"/>
                        </svg>
                    </button>
                    <div class="user-dropdown-menu" id="userDropdownMenu">
                        <a href="{{ route('user.profile') }}">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>
                            </svg>
                            My Profile
                        </a>
                        <div class="user-dropdown-divider"></div>
                        <a href="{{ route('certificate.participant-dashboard') }}">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/>
                            </svg>
                            My Certificates
                        </a>
                        <div class="user-dropdown-divider"></div>
                        <form method="POST" action="{{ route('logout') }}" style="margin:0;">
                            @csrf
                            <button type="submit">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/>
                                </svg>
                                Logout
                            </button>
                        </form>
                    </div>
                </div>
                @else
                <a href="{{ route('login') }}" class="login-btn">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>
                    </svg>
                    Login
                </a>
                @endif

            </div>

        </div>

    </nav>

    <!-- Content -->
    <div class="content-wrap">
        @yield('content')
    </div>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-inner">
            <div class="footer-top">
                <div class="footer-brand">
                    <img src="https://r2.fivemanage.com/eMY1LhlRUcWrX4POpj5V0/kepin/logo_certif.png" alt="Certificate Claim">
                    <div>
                        <div class="footer-title">Certificate Claim</div>
                        <div class="footer-tagline">Claim and verify your event certificates.</div>
                    </div>
                </div>
                <div class="footer-partners">
                    <span class="footer-label">Created by</span>
                    <div class="footer-logos">
                        <img src="{{ asset('images/logo-hmpti.png') }}" alt="HMPTI" loading="lazy">
                        <span class="footer-org">HMPTI</span>
                    </div>
                </div>
            </div>
            <div class="footer-bottom">© {{ date('Y') }} Certificate Claim System. All rights reserved.</div>
        </div>
    </footer>

    <!-- Mobile bottom nav -->
    <nav class="bottom-nav" id="bottomNav" aria-label="Mobile navigation">
        <a href="{{ route('certificate.index') }}" class="bn-item {{ request()->routeIs('certificate.index') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg><span>Events</span>
        </a>
        <a href="{{ route('certificate.track') }}" class="bn-item {{ request()->routeIs('certificate.track') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="M21 21l-4.35-4.35"/></svg><span>Track</span>
        </a>
        @auth
        <a href="{{ route('certificate.participant-dashboard') }}" class="bn-item {{ request()->routeIs('certificate.participant-dashboard') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg><span>Certificates</span>
        </a>
        <button type="button" class="bn-item {{ request()->routeIs('user.profile', 'admin.*') ? 'active' : '' }}" id="bnMore" aria-expanded="false" aria-controls="bnSheet">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg><span>Account</span>
        </button>
        @else
        <a href="{{ route('login') }}" class="bn-item {{ request()->routeIs('login') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/><polyline points="10 17 15 12 10 7"/><line x1="15" y1="12" x2="3" y2="12"/></svg><span>Login</span>
        </a>
        @endauth
    </nav>

    @auth
    <div class="bn-backdrop" id="bnBackdrop"></div>
    <div class="bn-sheet" id="bnSheet" role="dialog" aria-label="Account menu">
        <div class="bn-handle"></div>
        <div class="bn-sheet-user">{{ auth()->user()->name ?? auth()->user()->email }}</div>
        <a href="{{ route('user.profile') }}" class="bn-sheet-link {{ request()->routeIs('user.profile') ? 'active' : '' }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>My Profile</a>
        @if(in_array(auth()->user()->role, ['admin', 'superadmin']))
        <a href="{{ route('admin.dashboard') }}" class="bn-sheet-link"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>Admin Dashboard</a>
        @endif
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="bn-sheet-link danger"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>Logout</button>
        </form>
    </div>
    @endauth

    @stack('scripts')

    <script>
        // Bottom nav: hide on scroll down, show on scroll up
        (() => {
            const bn = document.getElementById('bottomNav');
            if (!bn) return;
            let lastY = window.scrollY;
            window.addEventListener('scroll', () => {
                const y = window.scrollY;
                if (Math.abs(y - lastY) < 6) return;
                bn.classList.toggle('hide', y > lastY && y > 80 && !document.body.classList.contains('sheet-open'));
                lastY = y;
            }, { passive: true });
        })();
    </script>

    <script>
        // Bottom sheet (More / Account)
        (() => {
            const btn = document.getElementById('bnMore');
            if (!btn) return;
            const setOpen = (open) => {
                document.body.classList.toggle('sheet-open', open);
                btn.setAttribute('aria-expanded', open);
            };
            btn.addEventListener('click', () => setOpen(!document.body.classList.contains('sheet-open')));
            document.getElementById('bnBackdrop').addEventListener('click', () => setOpen(false));
            document.addEventListener('keydown', (e) => { if (e.key === 'Escape') setOpen(false); });
        })();
    </script>

    <script>
        // Theme toggle
        const themeToggle = document.getElementById('themeToggle');
        const sunIcon = themeToggle?.querySelector('.icon-sun');
        const moonIcon = themeToggle?.querySelector('.icon-moon');

        function setTheme(theme) {
            document.documentElement.setAttribute('data-theme', theme);
            localStorage.setItem('theme', theme);
            if (sunIcon && moonIcon) {
                sunIcon.style.display = theme === 'dark' ? 'none' : 'block';
                moonIcon.style.display = theme === 'dark' ? 'block' : 'none';
            }
        }

        // Load saved theme or default to light
        const savedTheme = localStorage.getItem('theme') || 'light';
        setTheme(savedTheme);

        themeToggle?.addEventListener('click', () => {
            const currentTheme = document.documentElement.getAttribute('data-theme') || 'light';
            const newTheme = currentTheme === 'light' ? 'dark' : 'light';
            setTheme(newTheme);
        });

        // User dropdown
        function toggleUserDropdown() {
            const menu = document.getElementById('userDropdownMenu');
            menu.classList.toggle('show');
        }

        // Close dropdown when clicking outside
        document.addEventListener('click', (e) => {
            const dropdown = document.getElementById('userDropdown');
            if (dropdown && !dropdown.contains(e.target)) {
                const menu = document.getElementById('userDropdownMenu');
                if (menu) menu.classList.remove('show');
            }
        });

    </script>

</body>
</html>