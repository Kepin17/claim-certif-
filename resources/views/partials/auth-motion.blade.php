{{-- Shared look + playful motion for auth pages (login, forgot/reset password, OTP). Pure CSS + a few lines of JS. --}}
<style>
    /* ── Clean auth skin (overrides each page's own styles; `html body` wins over page CSS) ── */
    html body :is(.auth-hero, .otp-hero) {
        background:
            radial-gradient(60% 120% at 50% 0%, rgba(52,120,246,0.14) 0%, rgba(52,120,246,0) 70%);
        padding: 64px 24px 0;
        overflow: visible;
    }
    html body :is(.auth-hero, .otp-hero)::before,
    html body :is(.auth-hero, .otp-hero)::after { display: none; }

    html body :is(.auth-hero-icon, .otp-hero-icon) {
        width: 56px; height: 56px; border-radius: 16px; margin-bottom: 20px;
        background: var(--card);
        border: 1px solid rgba(0,0,0,0.07);
        box-shadow: 0 1px 2px rgba(16,24,40,0.05), 0 8px 24px rgba(52,120,246,0.14);
    }
    html body :is(.auth-hero-icon, .otp-hero-icon) svg { width: 24px; height: 24px; color: #3478F6; }
    html body :is(.auth-hero-label, .otp-hero-label) { color: #3478F6; letter-spacing: 0.1em; margin-bottom: 8px; }
    html body :is(.auth-hero-title, .otp-hero-title) {
        font-family: 'Fraunces', serif; font-weight: 400; font-size: 34px; letter-spacing: -0.02em;
        color: var(--ink); margin-bottom: 8px;
    }
    html body :is(.auth-hero-sub, .otp-hero-sub) { color: var(--ink-muted); font-size: 15px; max-width: 360px; margin: 0 auto; }

    html body :is(.auth-wrap, .otp-wrap) { margin: 28px auto 72px; max-width: 420px; }
    html body :is(.auth-card, .otp-card) {
        border: 1px solid rgba(0,0,0,0.07);
        border-radius: 20px;
        padding: 30px 28px;
        box-shadow: 0 1px 2px rgba(16,24,40,0.04), 0 16px 40px -12px rgba(16,24,40,0.12);
    }
    [data-theme="dark"] body :is(.auth-card, .otp-card, .auth-hero-icon, .otp-hero-icon) { border-color: rgba(255,255,255,0.08); box-shadow: none; }

    /* Fields: sentence-case labels, bordered inputs */
    html body :is(.a-label, .otp-input-label) {
        font-size: 13px; font-weight: 500; letter-spacing: 0; text-transform: none; color: var(--ink-mid);
    }
    html body .a-input {
        background: var(--card);
        border: 1px solid rgba(0,0,0,0.12);
        border-radius: 12px;
        padding: 12px 14px;
    }
    html body .a-input:hover { border-color: rgba(0,0,0,0.2); }
    html body .a-input:focus { border-color: #3478F6; box-shadow: 0 0 0 4px rgba(52,120,246,0.12); }
    [data-theme="dark"] body .a-input { border-color: rgba(255,255,255,0.12); }

    html body .a-btn {
        height: 48px; border-radius: 12px; font-weight: 600;
        box-shadow: 0 1px 2px rgba(16,24,40,0.08), inset 0 1px 0 rgba(255,255,255,0.15);
    }
    html body .a-info-box { background: var(--surface); border-radius: 12px; }
    html body :is(.a-alert, .ov-alert) { border-radius: 12px; }

    @media (max-width: 520px) {
        html body :is(.auth-hero, .otp-hero) { padding: 44px 20px 0; }
        html body :is(.auth-hero-title, .otp-hero-title) { font-size: 28px; }
        html body :is(.auth-wrap, .otp-wrap) { margin-top: 22px; padding: 0 16px; }
        html body :is(.auth-card, .otp-card) { padding: 24px 20px; }
    }
</style>
<style>
    /* Smooth cross-page fade/slide between auth pages (native View Transitions, ignored where unsupported) */
    @view-transition { navigation: auto; }
    ::view-transition-old(root) { animation: am-out 0.22s ease both; }
    ::view-transition-new(root) { animation: am-in 0.38s cubic-bezier(0.22, 1, 0.36, 1) both; }
    @keyframes am-out { to { opacity: 0; transform: translateY(-8px) scale(0.99); } }
    @keyframes am-in  { from { opacity: 0; transform: translateY(12px) scale(0.99); } }

    /* Hero: icon pops in with a little bounce, then floats */
    :is(.auth-hero-icon, .otp-hero-icon) {
        animation: am-pop 0.7s cubic-bezier(0.34, 1.56, 0.64, 1) both, am-float 3.6s ease-in-out 0.9s infinite;
    }
    :is(.auth-hero-label, .otp-hero-label) { animation: am-rise 0.5s cubic-bezier(0.22, 1, 0.36, 1) 0.12s both; }
    :is(.auth-hero-title, .otp-hero-title) { animation: am-rise 0.55s cubic-bezier(0.22, 1, 0.36, 1) 0.18s both; }
    :is(.auth-hero-sub,   .otp-hero-sub)   { animation: am-rise 0.55s cubic-bezier(0.22, 1, 0.36, 1) 0.24s both; }

    /* Card springs up, its contents follow one by one */
    :is(.auth-card, .otp-card) { animation: am-card 0.7s cubic-bezier(0.34, 1.3, 0.64, 1) 0.15s both; }
    .auth-card > :not(form), .auth-card form > *, .otp-card > :not(form), .otp-card form > * { animation: am-rise 0.45s cubic-bezier(0.22, 1, 0.36, 1) both; }
    .auth-card > :nth-child(1), .auth-card form > :nth-child(1), .otp-card > :nth-child(1), .otp-card form > :nth-child(1) { animation-delay: 0.30s; }
    .auth-card > :nth-child(2), .auth-card form > :nth-child(2), .otp-card > :nth-child(2), .otp-card form > :nth-child(2) { animation-delay: 0.36s; }
    .auth-card > :nth-child(3), .auth-card form > :nth-child(3), .otp-card > :nth-child(3), .otp-card form > :nth-child(3) { animation-delay: 0.42s; }
    .auth-card > :nth-child(4), .auth-card form > :nth-child(4), .otp-card > :nth-child(4), .otp-card form > :nth-child(4) { animation-delay: 0.48s; }
    .auth-card > :nth-child(n+5), .auth-card form > :nth-child(n+5), .otp-card > :nth-child(n+5), .otp-card form > :nth-child(n+5) { animation-delay: 0.54s; }

    /* Fields that appear later (e.g. name + confirm password for new accounts) pop in when shown */
    #nameField, #confirmPasswordField { animation: am-field 0.42s cubic-bezier(0.34, 1.4, 0.64, 1) both !important; }

    /* Inputs: soft lift on focus, label tints blue */
    .a-input { transition: border-color 0.18s, background 0.18s, box-shadow 0.18s, transform 0.18s cubic-bezier(0.34, 1.56, 0.64, 1) !important; }
    .a-input:focus { transform: translateY(-1px); }
    .a-field:focus-within .a-label { color: #3478F6; transition: color 0.18s; }

    /* Button: squish on press, bouncing dots while sending */
    .a-btn { position: relative; transition: transform 0.18s cubic-bezier(0.34, 1.56, 0.64, 1), background 0.15s, box-shadow 0.18s !important; }
    .a-btn:hover { transform: translateY(-1px); box-shadow: 0 8px 20px rgba(52,120,246,0.25); }
    .a-btn:active { transform: scale(0.96); }
    .a-btn.is-loading { color: transparent !important; pointer-events: none; }
    .a-btn.is-loading > * { visibility: hidden; }
    .a-btn.is-loading::after {
        content: ''; position: absolute; top: 50%; left: 50%;
        width: 7px; height: 7px; margin: -3.5px 0 0 -3.5px; border-radius: 50%;
        background: #fff; animation: am-dots 0.9s ease-in-out infinite;
    }

    /* Alerts: errors give a little shake, the rest slide in */
    :is(.a-alert, .ov-alert) { animation: am-rise 0.4s cubic-bezier(0.22, 1, 0.36, 1) 0.3s both; }
    :is(.a-alert, .ov-alert).error { animation: am-rise 0.4s cubic-bezier(0.22, 1, 0.36, 1) 0.3s both, am-shake 0.45s ease 0.7s; }

    @keyframes am-pop   { 0% { opacity: 0; transform: scale(0.4) rotate(-12deg); } 100% { opacity: 1; transform: none; } }
    @keyframes am-float { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-5px); } }
    @keyframes am-rise  { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: none; } }
    @keyframes am-card  { from { opacity: 0; transform: translateY(28px) scale(0.97); } to { opacity: 1; transform: none; } }
    @keyframes am-field { from { opacity: 0; transform: translateY(-6px) scale(0.98); } to { opacity: 1; transform: none; } }
    @keyframes am-shake { 0%, 100% { transform: none; } 20% { transform: translateX(-6px); } 40% { transform: translateX(5px); } 60% { transform: translateX(-3px); } 80% { transform: translateX(2px); } }
    @keyframes am-dots {
        0%, 100% { box-shadow: -14px 0 0 rgba(255,255,255,0.45), 14px 0 0 rgba(255,255,255,0.45); transform: translateY(0); }
        33%      { box-shadow: -14px -5px 0 #fff, 14px 0 0 rgba(255,255,255,0.45); transform: translateY(0); }
        66%      { box-shadow: -14px 0 0 rgba(255,255,255,0.45), 14px -5px 0 #fff; transform: translateY(-5px); }
    }

    @media (prefers-reduced-motion: reduce) {
        *, *::before, *::after, ::view-transition-old(root), ::view-transition-new(root) { animation: none !important; transition: none !important; }
    }
</style>
<script>
    // Show bouncing dots on the submit button once the form really submits (not when page JS blocks it).
    document.addEventListener('submit', function (e) {
        setTimeout(function () {
            if (e.defaultPrevented) return;
            var btn = e.target.querySelector('.a-btn[type=submit], button[type=submit].a-btn');
            if (btn) btn.classList.add('is-loading');
        });
    });
    window.addEventListener('pageshow', function () {
        document.querySelectorAll('.a-btn.is-loading').forEach(function (b) { b.classList.remove('is-loading'); });
    });
</script>
