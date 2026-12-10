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
    <script>document.documentElement.setAttribute('data-theme', localStorage.getItem('theme') || 'light');</script>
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
            --accent-mid: #60A5FA;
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

        /* ── NAV (matches main web) ── */
        .nav-bar {
            position: sticky;
            top: 0;
            z-index: 200;
            background: var(--card);
            border-bottom: 1px solid rgba(0,0,0,0.06);
        }
        [data-theme="dark"] .nav-bar { border-color: rgba(255,255,255,0.08); }

        .nav-inner {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            height: 64px;
        }

        .nav-logo {
            font-family: 'Fraunces', serif;
            font-size: 19px;
            font-weight: 500;
            color: var(--ink);
            letter-spacing: -0.01em;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 10px;
            flex-shrink: 0;
        }
        .nav-logo img { width: 36px; height: 36px; object-fit: contain; border-radius: 8px; }
        .nav-badge {
            font-family: 'Geist', sans-serif;
            font-size: 10.5px;
            font-weight: 500;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            color: var(--accent);
            background: var(--accent-lt);
            padding: 3px 8px;
            border-radius: 100px;
        }

        .nav-links { display: flex; align-items: center; gap: 2px; }

        .nav-link {
            font-size: 13.5px;
            font-weight: 500;
            color: var(--ink-muted);
            text-decoration: none;
            padding: 6px 11px;
            border-radius: var(--radius-sm);
            transition: color 0.15s, background 0.15s;
            position: relative;
            white-space: nowrap;
        }
        .nav-link:hover { color: var(--ink); background: rgba(0,0,0,0.04); }
        .nav-link.active { color: var(--ink); background: var(--accent-lt); }
        .nav-link.active::after {
            content: '';
            position: absolute;
            bottom: -1px;
            left: 11px;
            right: 11px;
            height: 2px;
            background: var(--accent);
            border-radius: 2px 2px 0 0;
        }
        [data-theme="dark"] .nav-link:hover { background: rgba(255,255,255,0.06); }
        [data-theme="dark"] .nav-link.active { background: rgba(52,120,246,0.15); color: #3478F6; }

        .nav-right { display: flex; align-items: center; gap: 6px; flex-shrink: 0; }

        .nav-search {
            width: 150px;
            padding: 8px 12px;
            font-size: 13px;
            font-family: inherit;
            color: var(--ink);
            background: var(--surface);
            border: 1px solid rgba(0,0,0,0.08);
            border-radius: var(--radius-sm);
            outline: none;
            transition: width 0.2s, border-color 0.2s;
        }
        .nav-search:focus { width: 210px; border-color: var(--accent); }

        .icon-btn, .user-dropdown-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            height: 38px;
            border: 1px solid rgba(0,0,0,0.08);
            border-radius: var(--radius-sm);
            background: transparent;
            cursor: pointer;
            font-family: inherit;
            font-size: 13px;
            font-weight: 500;
            color: var(--ink-mid);
            transition: background 0.15s, color 0.15s, transform 0.1s;
        }
        .icon-btn { width: 38px; flex-shrink: 0; }
        .user-dropdown-btn { padding: 0 12px; }
        .icon-btn:hover, .user-dropdown-btn:hover { background: rgba(0,0,0,0.04); color: var(--ink); }
        .icon-btn:active { transform: scale(0.96); }
        .icon-btn svg { width: 18px; height: 18px; }
        .user-dropdown-btn svg { width: 16px; height: 16px; }
        .user-dropdown-btn span { max-width: 140px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
        [data-theme="dark"] .nav-search,
        [data-theme="dark"] .icon-btn,
        [data-theme="dark"] .user-dropdown-btn { border-color: rgba(255,255,255,0.1); }
        [data-theme="dark"] .icon-btn:hover,
        [data-theme="dark"] .user-dropdown-btn:hover { background: rgba(255,255,255,0.08); }

        .user-dropdown { position: relative; }
        .user-dropdown-menu {
            position: absolute;
            top: 100%;
            right: 0;
            margin-top: 8px;
            min-width: 190px;
            padding: 4px;
            background: var(--card);
            border: 1px solid rgba(0,0,0,0.08);
            border-radius: var(--radius-md);
            box-shadow: 0 8px 28px rgba(0,0,0,0.12);
            display: flex;
            flex-direction: column;
            z-index: 300;
            opacity: 0;
            transform: translateY(-4px);
            pointer-events: none;
            transition: opacity 0.15s, transform 0.15s;
        }
        .user-dropdown-menu.show { opacity: 1; transform: none; pointer-events: auto; }
        .user-dropdown-menu a,
        .user-dropdown-menu button {
            display: flex;
            align-items: center;
            gap: 10px;
            width: 100%;
            padding: 9px 12px;
            font-family: inherit;
            font-size: 13px;
            font-weight: 500;
            color: var(--ink-mid);
            text-decoration: none;
            background: none;
            border: none;
            border-radius: var(--radius-sm);
            cursor: pointer;
            text-align: left;
            transition: background 0.15s, color 0.15s;
        }
        .user-dropdown-menu a:hover,
        .user-dropdown-menu button:hover { background: rgba(0,0,0,0.04); color: var(--ink); }
        .user-dropdown-menu button.danger { color: var(--danger); }
        .user-dropdown-menu svg { width: 16px; height: 16px; flex-shrink: 0; }
        .user-dropdown-divider { height: 1px; background: rgba(0,0,0,0.06); margin: 4px 0; }
        [data-theme="dark"] .user-dropdown-menu { border-color: rgba(255,255,255,0.1); }
        [data-theme="dark"] .user-dropdown-menu a:hover,
        [data-theme="dark"] .user-dropdown-menu button:hover { background: rgba(255,255,255,0.06); }

        /* Shared surfaces get a visible edge in dark mode */
        [data-theme="dark"] .bottom-nav,
        [data-theme="dark"] .bn-sheet-search { border-color: rgba(255,255,255,0.08); }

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
            .nav-inner { height: 56px; padding: 0 16px; }
            .nav-links, .nav-search, .user-dropdown { display: none; }
            .main-content { padding: 24px 16px 40px; }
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



        /* ── BUTTON ROWS (page-level actions) ── */
        .btn-row { display: flex; flex-wrap: wrap; align-items: center; gap: 10px; margin-bottom: 24px; }
        .btn-row > form { margin: 0; display: flex; }
        .btn-row a, .btn-row button { white-space: nowrap; }
        .btn-secondary {
            background: var(--card) !important;
            color: var(--ink) !important;
            border: 1px solid rgba(0,0,0,0.1) !important;
        }
        .btn-secondary:hover { background: var(--surface) !important; border-color: rgba(0,0,0,0.18) !important; }
        [data-theme="dark"] .btn-secondary { border-color: rgba(255,255,255,0.14) !important; }

        @media (max-width: 768px) {
            .page-header { flex-wrap: wrap; gap: 10px; align-items: flex-start; margin-bottom: 20px !important; }
            .page-header > * { min-width: 0; }
            .page-title { font-size: 26px !important; overflow-wrap: anywhere; }
            .btn-row { gap: 8px; width: 100%; }
            .btn-row > a, .btn-row > button, .btn-row > form { flex: 1 1 calc(50% - 4px); }
            .btn-row > :first-child:nth-last-child(odd) { flex-basis: 100%; }
            .btn-row a, .btn-row button { justify-content: center; min-height: 44px; width: 100%; }
            /* Filter bars: stack inputs and make the submit full width */
            .filters, .filter-bar { flex-direction: column; align-items: stretch !important; }
            .filters > *, .filter-bar > * { width: 100% !important; max-width: none !important; }
        }


        /* ── INFINITE SCROLL ── */
        .infinite-sentinel { height: 1px; }
        .infinite-sentinel.loading {
            height: 28px; width: 28px; margin: 24px auto;
            border: 2.5px solid var(--accent-lt); border-top-color: var(--accent);
            border-radius: 50%; animation: inf-spin 0.7s linear infinite;
        }
        @keyframes inf-spin { to { transform: rotate(360deg); } }

        /* ── DATA CARDS (replaces tables in admin lists) ── */
        .dcard-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 14px;
        }
        .dcard {
            display: flex;
            flex-direction: column;
            gap: 14px;
            min-width: 0;
            padding: 18px;
            background: var(--card);
            border: 1px solid rgba(0,0,0,0.07);
            border-radius: var(--radius-lg);
            transition: transform 0.2s, box-shadow 0.2s, border-color 0.2s;
            animation: dcard-in 0.4s cubic-bezier(0.32,0.72,0,1) both;
        }
        .dcard:hover { transform: translateY(-2px); box-shadow: 0 10px 30px rgba(0,0,0,0.08); border-color: rgba(0,0,0,0.12); }
        .dcard-grid > .dcard:nth-child(2) { animation-delay: 0.03s; }
        .dcard-grid > .dcard:nth-child(3) { animation-delay: 0.06s; }
        .dcard-grid > .dcard:nth-child(4) { animation-delay: 0.09s; }
        .dcard-grid > .dcard:nth-child(n+5) { animation-delay: 0.12s; }
        @keyframes dcard-in { from { opacity: 0; transform: translateY(8px); } to { opacity: 1; transform: none; } }

        .dcard-head { display: flex; align-items: flex-start; justify-content: space-between; gap: 12px; }
        .dcard-head-main { display: flex; align-items: center; gap: 12px; min-width: 0; }
        .dcard-title { font-size: 15px; font-weight: 500; color: var(--ink); overflow-wrap: anywhere; }
        .dcard-title a { color: inherit; text-decoration: none; }
        .dcard-title a:hover { color: var(--accent); }
        .dcard-sub { margin-top: 2px; font-size: 12.5px; color: var(--ink-muted); overflow-wrap: anywhere; }
        .dcard-thumb { width: 44px; height: 44px; flex-shrink: 0; border-radius: 10px; object-fit: cover; background: var(--surface); }
        .dcard-avatar {
            width: 38px; height: 38px; flex-shrink: 0; border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            background: var(--accent-lt); color: var(--accent);
            font-size: 14px; font-weight: 600; text-transform: uppercase;
        }

        .dcard-meta { display: grid; grid-template-columns: 1fr 1fr; gap: 12px 16px; margin: 0; }
        .dcard-meta > div { min-width: 0; }
        .dcard-meta .full { grid-column: 1 / -1; }
        .dcard-meta dt { font-size: 10.5px; font-weight: 500; letter-spacing: 0.07em; text-transform: uppercase; color: var(--ink-muted); }
        .dcard-meta dd { margin: 3px 0 0; font-size: 13px; color: var(--ink-mid); overflow-wrap: anywhere; }

        .dcard-foot {
            display: flex; align-items: center; justify-content: space-between; gap: 8px; flex-wrap: wrap;
            margin-top: auto; padding-top: 12px;
            border-top: 1px solid rgba(0,0,0,0.05);
        }
        .dcard-actions { display: flex; align-items: center; gap: 6px; flex-wrap: wrap; }
        .dcard-actions form { margin: 0; }

        [data-theme="dark"] .dcard { border-color: rgba(255,255,255,0.08); }
        [data-theme="dark"] .dcard-foot { border-color: rgba(255,255,255,0.06); }

        @media (max-width: 768px) {
            .dcard-grid { grid-template-columns: 1fr; gap: 10px; }
            .dcard { padding: 16px; border-radius: var(--radius-md); }
        }
        @media (hover: none) { .dcard:hover { transform: none; box-shadow: none; } }
        @media (prefers-reduced-motion: reduce) { .dcard { animation: none; } }

        /* ── PROGRESS OVERLAY ── */
        .px-overlay {
            position: fixed;
            inset: 0;
            z-index: 1000;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
            background: rgba(19,18,16,0.38);
            -webkit-backdrop-filter: blur(6px);
            backdrop-filter: blur(6px);
            opacity: 0;
            visibility: hidden;
            transition: opacity 0.3s, visibility 0s 0.3s;
        }
        .px-overlay.show { opacity: 1; visibility: visible; transition: opacity 0.3s; }
        .px-card {
            width: 100%;
            max-width: 360px;
            padding: 28px 26px 24px;
            background: var(--card);
            border-radius: 22px;
            box-shadow: 0 24px 60px rgba(0,0,0,0.22);
            text-align: center;
            transform: translateY(12px) scale(0.96);
            transition: transform 0.45s cubic-bezier(0.32,0.72,0,1);
        }
        .px-overlay.show .px-card { transform: none; }
        .px-ring { width: 64px; height: 64px; margin: 0 auto 18px; position: relative; }
        .px-ring svg { width: 100%; height: 100%; animation: px-spin 1.1s linear infinite; }
        .px-ring circle { fill: none; stroke-width: 5; stroke-linecap: round; }
        .px-ring .track { stroke: var(--accent-lt); }
        .px-ring .arc { stroke: var(--accent); stroke-dasharray: 60 140; animation: px-dash 1.6s ease-in-out infinite; }
        .px-ring .pct {
            position: absolute;
            inset: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
            font-weight: 500;
            color: var(--ink);
            font-variant-numeric: tabular-nums;
        }
        @keyframes px-spin { to { transform: rotate(360deg); } }
        @keyframes px-dash {
            0%   { stroke-dasharray: 10 190; stroke-dashoffset: 0; }
            50%  { stroke-dasharray: 90 110; stroke-dashoffset: -30; }
            100% { stroke-dasharray: 10 190; stroke-dashoffset: -190; }
        }
        .px-title { font-family: 'Fraunces', serif; font-size: 19px; font-weight: 500; color: var(--ink); letter-spacing: -0.01em; }
        .px-step {
            min-height: 20px;
            margin-top: 6px;
            font-size: 13px;
            color: var(--ink-muted);
            transition: opacity 0.25s, transform 0.25s;
        }
        .px-step.swap { opacity: 0; transform: translateY(4px); }
        .px-bar { height: 6px; margin-top: 20px; background: var(--surface); border-radius: 100px; overflow: hidden; }
        .px-bar-fill {
            height: 100%;
            width: 0%;
            border-radius: inherit;
            background: linear-gradient(90deg, var(--accent), var(--accent-mid), var(--accent));
            background-size: 200% 100%;
            animation: px-shimmer 1.4s linear infinite;
            transition: width 0.5s cubic-bezier(0.4,0,0.2,1);
        }
        @keyframes px-shimmer { to { background-position: -200% 0; } }
        .px-hint { margin-top: 14px; font-size: 11.5px; color: var(--ink-faint); }

        /* ── RESULT TOASTS ── */
        .toast-stack {
            position: fixed;
            top: 80px;
            right: 20px;
            z-index: 1100;
            display: flex;
            flex-direction: column;
            gap: 10px;
            width: min(380px, calc(100vw - 32px));
            pointer-events: none;
        }
        .toast {
            position: relative;
            display: flex;
            align-items: flex-start;
            gap: 12px;
            padding: 14px 40px 16px 14px;
            background: var(--card);
            border: 1px solid rgba(0,0,0,0.06);
            border-radius: 16px;
            box-shadow: 0 14px 40px rgba(0,0,0,0.14);
            overflow: hidden;
            pointer-events: auto;
            animation: toast-in 0.55s cubic-bezier(0.32,0.72,0,1) both;
        }
        .toast.leaving { animation: toast-out 0.35s cubic-bezier(0.4,0,1,1) both; }
        .toast.error { animation: toast-in 0.55s cubic-bezier(0.32,0.72,0,1) both, toast-shake 0.5s 0.5s ease both; }
        [data-theme="dark"] .toast { border-color: rgba(255,255,255,0.08); }
        @keyframes toast-in { from { opacity: 0; transform: translateX(24px) scale(0.96); } to { opacity: 1; transform: none; } }
        @keyframes toast-out { to { opacity: 0; transform: translateX(24px) scale(0.96); } }
        @keyframes toast-shake {
            0%, 100% { transform: none; }
            20% { transform: translateX(-6px); } 40% { transform: translateX(5px); }
            60% { transform: translateX(-3px); } 80% { transform: translateX(2px); }
        }
        .toast-icon {
            width: 34px;
            height: 34px;
            flex-shrink: 0;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            animation: toast-pop 0.5s 0.15s cubic-bezier(0.34,1.56,0.64,1) both;
        }
        .toast-icon svg { width: 18px; height: 18px; fill: none; stroke: currentColor; stroke-width: 2.6; stroke-linecap: round; stroke-linejoin: round; }
        .toast-icon svg * { stroke-dasharray: 30; stroke-dashoffset: 30; animation: toast-draw 0.45s 0.4s ease-out forwards; }
        .toast.success .toast-icon { background: rgba(22,163,74,0.12); color: #16A34A; }
        .toast.error   .toast-icon { background: var(--danger-lt); color: var(--danger); }
        .toast.info    .toast-icon { background: var(--accent-lt); color: var(--accent); }
        @keyframes toast-pop { from { transform: scale(0.4); opacity: 0; } to { transform: none; opacity: 1; } }
        @keyframes toast-draw { to { stroke-dashoffset: 0; } }
        .toast-body { flex: 1; min-width: 0; padding-top: 1px; }
        .toast-title { font-size: 14px; font-weight: 500; color: var(--ink); }
        .toast-msg { margin-top: 2px; font-size: 13px; line-height: 1.45; color: var(--ink-mid); word-wrap: break-word; }
        .toast-close {
            position: absolute;
            top: 10px;
            right: 10px;
            width: 26px;
            height: 26px;
            border: none;
            border-radius: 8px;
            background: transparent;
            color: var(--ink-muted);
            font-size: 18px;
            line-height: 1;
            cursor: pointer;
        }
        .toast-close:hover { background: rgba(0,0,0,0.05); color: var(--ink); }
        .toast-timer { position: absolute; left: 0; bottom: 0; height: 3px; width: 100%; transform-origin: left; animation: toast-timer linear forwards; }
        .toast:hover .toast-timer { animation-play-state: paused; }
        .toast.success .toast-timer { background: #16A34A; }
        .toast.error   .toast-timer { background: var(--danger); }
        .toast.info    .toast-timer { background: var(--accent); }
        @keyframes toast-timer { from { transform: scaleX(1); } to { transform: scaleX(0); } }

        @media (max-width: 768px) {
            .toast-stack { top: 68px; left: 16px; right: 16px; width: auto; }
            @keyframes toast-in { from { opacity: 0; transform: translateY(-16px) scale(0.96); } to { opacity: 1; transform: none; } }
            @keyframes toast-out { to { opacity: 0; transform: translateY(-16px) scale(0.96); } }
        }

        @media (prefers-reduced-motion: reduce) {
            .px-ring svg, .px-ring .arc, .px-bar-fill, .toast, .toast-icon, .toast-icon svg * { animation: none !important; }
            .toast-icon svg * { stroke-dashoffset: 0; }
        }
    </style>
</head>
<body>

    <!-- Navigation -->
    <nav class="nav-bar">
        <div class="nav-inner">
            <a href="{{ route('admin.dashboard') }}" class="nav-logo">
                <img src="https://r2.fivemanage.com/eMY1LhlRUcWrX4POpj5V0/kepin/logo_certif.png" alt="Logo">
                <span>Certificate Claim</span>
                <span class="nav-badge">Admin</span>
            </a>

            <div class="nav-links">
                <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">Dashboard</a>
                <a href="{{ route('admin.events.index') }}" class="nav-link {{ request()->routeIs('admin.events.*') ? 'active' : '' }}">Events</a>
                <a href="{{ route('admin.pending') }}" class="nav-link {{ request()->routeIs('admin.pending') ? 'active' : '' }}">Pending</a>
                <a href="{{ route('admin.rejected') }}" class="nav-link {{ request()->routeIs('admin.rejected*') ? 'active' : '' }}">Rejected</a>
                <a href="{{ route('admin.generated') }}" class="nav-link {{ request()->routeIs('admin.generated*') ? 'active' : '' }}">Generated</a>
                <a href="{{ route('admin.users.index') }}" class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">Users</a>
                <a href="{{ route('admin.activity-log') }}" class="nav-link {{ request()->routeIs('admin.activity-log') ? 'active' : '' }}">Log</a>
            </div>

            <div class="nav-right">
                <form action="{{ route('admin.search') }}" method="GET">
                    <input type="search" name="q" value="{{ request('q') }}" placeholder="Search claims…" class="nav-search">
                </form>

                <button class="icon-btn" id="themeToggle" type="button" aria-label="Toggle dark mode">
                    <svg class="icon-sun" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="5"/><line x1="12" y1="1" x2="12" y2="3"/><line x1="12" y1="21" x2="12" y2="23"/><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"/><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"/><line x1="1" y1="12" x2="3" y2="12"/><line x1="21" y1="12" x2="23" y2="12"/><line x1="4.22" y1="19.78" x2="5.64" y2="18.36"/><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"/></svg>
                    <svg class="icon-moon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display:none"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>
                </button>

                <div class="user-dropdown" id="userDropdown">
                    <button class="user-dropdown-btn" type="button" id="userDropdownBtn" aria-haspopup="true" aria-expanded="false">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                        <span>{{ auth()->user()->name ?? auth()->user()->email }}</span>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width:14px;height:14px;"><polyline points="6 9 12 15 18 9"/></svg>
                    </button>
                    <div class="user-dropdown-menu" id="userDropdownMenu">
                        <a href="{{ route('certificate.index') }}">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
                            View main site
                        </a>
                        <div class="user-dropdown-divider"></div>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="danger">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                                Logout
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </nav>


    <!-- Progress overlay (shown while a form marked data-progress is submitting) -->
    <div class="px-overlay" id="pxOverlay" role="alertdialog" aria-live="assertive" aria-busy="true" aria-labelledby="pxTitle">
        <div class="px-card">
            <div class="px-ring">
                <svg viewBox="0 0 70 70"><circle class="track" cx="35" cy="35" r="30"/><circle class="arc" cx="35" cy="35" r="30"/></svg>
                <span class="pct" id="pxPct">0%</span>
            </div>
            <div class="px-title" id="pxTitle">Processing…</div>
            <div class="px-step" id="pxStep">Please wait</div>
            <div class="px-bar"><div class="px-bar-fill" id="pxFill"></div></div>
            <div class="px-hint">Please don't close or refresh this page.</div>
        </div>
    </div>

    <!-- Result toasts (from session flash) -->
    <div class="toast-stack" id="toastStack" aria-live="polite"></div>
    @php
        $flashToasts = collect(['success', 'error', 'info'])
            ->filter(fn ($k) => session()->has($k))
            ->map(fn ($k) => ['type' => $k, 'message' => session($k)])
            ->values();
    @endphp
    <script>window.__flashToasts = @json($flashToasts);</script>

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
        <a href="{{ route('admin.users.index') }}" class="bn-sheet-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>Users</a>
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
        // ── Progress overlay ─────────────────────────────────────────────
        // Any <form data-progress="Title" data-progress-steps="a|b|c"> shows it on submit.
        // ponytail: progress is simulated (eases toward 92%); forms post normally, so real per-item progress would need a polling endpoint.
        window.showProgress = (title, steps) => {
            const ov = document.getElementById('pxOverlay');
            const fill = document.getElementById('pxFill'), pct = document.getElementById('pxPct');
            const stepEl = document.getElementById('pxStep');
            steps = (steps && steps.length) ? steps : ['Sending request…', 'Processing data…', 'Almost done…'];
            document.getElementById('pxTitle').textContent = title || 'Processing…';
            stepEl.textContent = steps[0];
            let p = 0, i = 0;
            ov.classList.add('show');
            clearInterval(window.__pxTick); clearInterval(window.__pxStep);
            window.__pxTick = setInterval(() => {
                p += (92 - p) * 0.06;
                fill.style.width = p + '%';
                pct.textContent = Math.round(p) + '%';
            }, 120);
            window.__pxStep = setInterval(() => {
                if (i >= steps.length - 1) return;
                stepEl.classList.add('swap');
                setTimeout(() => { stepEl.textContent = steps[++i]; stepEl.classList.remove('swap'); }, 250);
            }, 1600);
        };
        window.hideProgress = () => {
            clearInterval(window.__pxTick); clearInterval(window.__pxStep);
            document.getElementById('pxOverlay').classList.remove('show');
        };

        document.addEventListener('submit', (e) => {
            const form = e.target;
            if (e.defaultPrevented || !form.matches('form[data-progress]')) return; // e.g. confirm() cancelled
            form.querySelectorAll('button[type="submit"], button:not([type])').forEach(b => b.disabled = true);
            const steps = form.dataset.progressSteps ? form.dataset.progressSteps.split('|') : null;
            showProgress(form.dataset.progress, steps);
        });
        // Back/forward cache: never restore a page with the overlay stuck open
        window.addEventListener('pageshow', (e) => {
            if (!e.persisted) return;
            hideProgress();
            document.querySelectorAll('form[data-progress] button[disabled]').forEach(b => b.disabled = false);
        });

        // ── Result toasts ────────────────────────────────────────────────
        window.toast = (type, message, ms = 5500) => {
            const icons = {
                success: '<polyline points="20 6 9 17 4 12"/>',
                error:   '<line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>',
                info:    '<line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/>',
            };
            const titles = { success: 'Success', error: 'Something went wrong', info: 'Heads up' };
            const el = document.createElement('div');
            el.className = 'toast ' + type;
            el.setAttribute('role', type === 'error' ? 'alert' : 'status');
            el.innerHTML = `<div class="toast-icon"><svg viewBox="0 0 24 24">${icons[type] || icons.info}</svg></div>
                <div class="toast-body"><div class="toast-title"></div><div class="toast-msg"></div></div>
                <button class="toast-close" type="button" aria-label="Dismiss">&times;</button>
                <div class="toast-timer" style="animation-duration:${ms}ms"></div>`;
            el.querySelector('.toast-title').textContent = titles[type] || titles.info;
            el.querySelector('.toast-msg').textContent = message;
            const close = () => {
                if (el.classList.contains('leaving')) return;
                el.classList.add('leaving');
                el.addEventListener('animationend', () => el.remove(), { once: true });
            };
            el.querySelector('.toast-close').addEventListener('click', close);
            el.querySelector('.toast-timer').addEventListener('animationend', close);
            document.getElementById('toastStack').appendChild(el);
        };
        (window.__flashToasts || []).forEach((t, i) => setTimeout(() => toast(t.type, t.message), 150 + i * 120));
    </script>
    <script>
        // Theme toggle (same storage key as main web, so both stay in sync)
        (() => {
            const btn = document.getElementById('themeToggle');
            const sun = btn.querySelector('.icon-sun'), moon = btn.querySelector('.icon-moon');
            const apply = (t) => {
                document.documentElement.setAttribute('data-theme', t);
                localStorage.setItem('theme', t);
                sun.style.display = t === 'dark' ? 'none' : 'block';
                moon.style.display = t === 'dark' ? 'block' : 'none';
            };
            apply(localStorage.getItem('theme') || 'light');
            btn.addEventListener('click', () => apply(document.documentElement.getAttribute('data-theme') === 'dark' ? 'light' : 'dark'));
        })();

        // User dropdown
        (() => {
            const wrap = document.getElementById('userDropdown');
            const btn = document.getElementById('userDropdownBtn');
            const menu = document.getElementById('userDropdownMenu');
            const set = (open) => { menu.classList.toggle('show', open); btn.setAttribute('aria-expanded', open); };
            btn.addEventListener('click', () => set(!menu.classList.contains('show')));
            document.addEventListener('click', (e) => { if (!wrap.contains(e.target)) set(false); });
            document.addEventListener('keydown', (e) => { if (e.key === 'Escape') set(false); });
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
    
    // Infinite scroll: a .infinite-sentinel right after a list container loads the next page's items into it.
    document.querySelectorAll('.infinite-sentinel').forEach(function (sentinel) {
        var list = sentinel.previousElementSibling;
        if (!list || !sentinel.dataset.infiniteNext) { sentinel.remove(); return; }
        var loading = false;
        var io = new IntersectionObserver(function (entries) {
            if (!entries[0].isIntersecting || loading) return;
            loading = true;
            sentinel.classList.add('loading');
            fetch(sentinel.dataset.infiniteNext, { headers: { 'X-Requested-With': 'XMLHttpRequest' }, credentials: 'same-origin' })
                .then(function (r) { if (!r.ok) throw new Error(r.status); return r.text(); })
                .then(function (html) {
                    var next = new DOMParser().parseFromString(html, 'text/html').querySelector('.infinite-sentinel');
                    var items = next && next.previousElementSibling;
                    if (items) list.append.apply(list, Array.from(items.children));
                    var url = next && next.dataset.infiniteNext;
                    if (url) { sentinel.dataset.infiniteNext = url; loading = false; sentinel.classList.remove('loading'); }
                    else { io.disconnect(); sentinel.remove(); } // all data loaded: stop
                })
                .catch(function () { loading = false; sentinel.classList.remove('loading'); });
        }, { rootMargin: '400px 0px' });
        io.observe(sentinel);
    });
</script>

</body>
</html>
