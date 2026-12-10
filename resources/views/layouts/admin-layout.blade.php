<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="description" content="Admin Dashboard for Certificate Management System">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title', 'Admin Dashboard')</title>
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
            --accent:     #2D5016;
            --accent-lt:  #EBF2E3;
            --accent-mid: #4A8022;
            --danger:     #8C2C1A;
            --danger-lt:  #F9EDE9;
            --radius-sm:  6px;
            --radius-md:  12px;
            --radius-lg:  18px;
        }

        body {
            font-family: 'Geist', sans-serif;
            background-color: var(--surface);
            color: var(--ink);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* Nav */
        .nav-bar {
            position: sticky;
            top: 0;
            z-index: 100;
            background: var(--card);
            border-bottom: 1px solid rgba(0,0,0,0.06);
            padding: 0 40px;
        }

        .nav-inner {
            max-width: 1100px;
            margin: 0 auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 64px;
        }

        .nav-logo {
            font-family: 'Fraunces', serif;
            font-size: 17px;
            font-weight: 500;
            color: var(--ink);
            letter-spacing: -0.01em;
            text-decoration: none;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 24px;
        }

        .nav-link {
            font-size: 14px;
            font-weight: 500;
            color: var(--ink-muted);
            text-decoration: none;
            transition: color 0.2s;
        }

        .nav-link:hover, .nav-link.active {
            color: var(--ink);
        }

        .nav-link.active {
            position: relative;
        }

        .nav-link.active::after {
            content: '';
            position: absolute;
            bottom: -22px;
            left: 0;
            right: 0;
            height: 2px;
            background: var(--accent);
        }

        .nav-logout {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 7px 14px;
        border-radius: 100px;
        border: 1px solid var(--danger);
        background: transparent;
        color: var(--danger);
        font-size: 13px;
        font-weight: 500;
        text-decoration: none;
        transition: background 0.15s;
        cursor: pointer;
        }
        .nav-logout:hover { background: var(--danger-lt); }

        /* Pagination */
        .pagination {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 8px;
            margin-top: 24px;
            padding: 16px 0;
        }

        .pagination .pagination {
            display: flex;
            gap: 6px;
            list-style: none;
            margin: 0;
            padding: 0;
        }

        .pagination .pagination li {
            display: flex;
        }

        .pagination .pagination li a,
        .pagination .pagination li span {
            display: flex;
            align-items: center;
            justify-content: center;
            min-width: 36px;
            height: 36px;
            padding: 0 12px;
            font-size: 13px;
            font-weight: 500;
            color: var(--ink-muted);
            text-decoration: none;
            border-radius: var(--radius-sm);
            border: 1px solid rgba(0,0,0,0.08);
            background: var(--card);
            transition: all 0.2s;
        }

        .pagination .pagination li a:hover {
            background: var(--surface);
            color: var(--ink);
            border-color: rgba(0,0,0,0.12);
        }

        .pagination .pagination li.active span {
            background: var(--accent);
            color: #FFFFFF;
            border-color: var(--accent);
        }

        .pagination .pagination li.disabled span {
            opacity: 0.4;
            cursor: not-allowed;
        }

        .pagination .pagination li.disabled span:hover {
            background: var(--card);
            color: var(--ink-muted);
            border-color: rgba(0,0,0,0.08);
        }

        /* Main */
        .main {
            flex: 1;
            overflow-y: auto;
        }

        /* Override for individual views */
        .main-content {
            max-width: 1400px;
            margin: 0 auto;
            padding: 48px 40px 80px;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .nav-bar { padding: 0 20px; }
            .nav-inner { height: 56px; }
            .nav-links { display: none; }
            .nav-bar { position: relative; }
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
    </style>
</head>
<body>

    <!-- Navigation -->
    <nav class="nav-bar">
        <div class="nav-inner">
            <a href="{{ route('admin.dashboard') }}" class="nav-logo">Admin Dashboard</a>
            <div class="nav-links">
                <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">Dashboard</a>
                <a href="{{ route('admin.events.index') }}" class="nav-link {{ request()->routeIs('admin.events.*') ? 'active' : '' }}">Events</a>
                <a href="{{ route('admin.pending') }}" class="nav-link {{ request()->routeIs('admin.pending') ? 'active' : '' }}">Pending</a>
                <a href="{{ route('admin.rejected') }}" class="nav-link {{ request()->routeIs('admin.rejected*') ? 'active' : '' }}">Rejected</a>
                <a href="{{ route('admin.generated') }}" class="nav-link {{ request()->routeIs('admin.generated*') ? 'active' : '' }}">Generated</a>
                @if(auth()->user()?->role === 'superadmin')
                <a href="{{ route('admin.users.index') }}" class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">Users</a>
                @endif
                <a href="{{ route('admin.activity-log') }}" class="nav-link {{ request()->routeIs('admin.activity-log') ? 'active' : '' }}">Log</a>
                <form action="{{ route('admin.search') }}" method="GET" style="display:flex;align-items:center;">
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="Search…" style="padding:6px 12px;font-size:13px;font-family:'Geist',sans-serif;background:rgba(0,0,0,0.06);border:1px solid rgba(0,0,0,0.08);border-radius:6px;color:var(--ink);width:140px;transition:width 0.2s;" onfocus="this.style.width='200px'" onblur="this.style.width='140px'">
                </form>
                <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                    @csrf
                    <button type="submit" class="nav-logout">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/>
                        </svg>
                        Logout
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="main">
        @yield('content')
    </main>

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
        <a href="{{ route('admin.dashboard') }}" class="bn-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/></svg><span>Dashboard</span>
        </a>
        <a href="{{ route('admin.events.index') }}" class="bn-item {{ request()->routeIs('admin.events.*') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg><span>Events</span>
        </a>
        <a href="{{ route('admin.pending') }}" class="bn-item {{ request()->routeIs('admin.pending') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><polyline points="12 7 12 12 15 14"/></svg><span>Pending</span>
        </a>
        <a href="{{ route('admin.generated') }}" class="bn-item {{ request()->routeIs('admin.generated*') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg><span>Generated</span>
        </a>
        <button type="button" class="bn-item {{ request()->routeIs('admin.rejected*', 'admin.users.*', 'admin.activity-log', 'admin.search') ? 'active' : '' }}" id="bnMore" aria-expanded="false" aria-controls="bnSheet">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="5" cy="12" r="1.5"/><circle cx="12" cy="12" r="1.5"/><circle cx="19" cy="12" r="1.5"/></svg><span>More</span>
        </button>
    </nav>

    <div class="bn-backdrop" id="bnBackdrop"></div>
    <div class="bn-sheet" id="bnSheet" role="dialog" aria-label="More menu">
        <div class="bn-handle"></div>
        <form action="{{ route('admin.search') }}" method="GET">
            <input type="search" name="q" value="{{ request('q') }}" placeholder="Search claims…" class="bn-sheet-search">
        </form>
        <a href="{{ route('admin.rejected') }}" class="bn-sheet-link {{ request()->routeIs('admin.rejected*') ? 'active' : '' }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>Rejected</a>
        @if(auth()->user()?->role === 'superadmin')
        <a href="{{ route('admin.users.index') }}" class="bn-sheet-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>Users</a>
        @endif
        <a href="{{ route('admin.activity-log') }}" class="bn-sheet-link {{ request()->routeIs('admin.activity-log') ? 'active' : '' }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><line x1="8" y1="6" x2="21" y2="6"/><line x1="8" y1="12" x2="21" y2="12"/><line x1="8" y1="18" x2="21" y2="18"/><line x1="3" y1="6" x2="3.01" y2="6"/><line x1="3" y1="12" x2="3.01" y2="12"/><line x1="3" y1="18" x2="3.01" y2="18"/></svg>Activity Log</a>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="bn-sheet-link danger"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>Logout</button>
        </form>
    </div>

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
        // "More" bottom sheet
        (() => {
            const btn = document.getElementById('bnMore');
            const setOpen = (open) => {
                document.body.classList.toggle('sheet-open', open);
                btn.setAttribute('aria-expanded', open);
            };
            btn.addEventListener('click', () => setOpen(!document.body.classList.contains('sheet-open')));
            document.getElementById('bnBackdrop').addEventListener('click', () => setOpen(false));
            document.addEventListener('keydown', (e) => { if (e.key === 'Escape') setOpen(false); });
        })();
    </script>

</body>
</html>
