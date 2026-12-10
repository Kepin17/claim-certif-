{{-- Clean, light look shared by user pages (events, claim, track, status, my certificates).
     Overrides each page's own CSS; `html body` gives it the higher specificity. --}}
<style>
    /* Page + hero: soft blue glow instead of solid gradient bands */
    html body .oui-page { background: var(--surface); }
    html body :is(.oui-hero, .ev-hero, .oui-hero-status) {
        background: radial-gradient(60% 140% at 50% 0%, rgba(52,120,246,0.13) 0%, rgba(52,120,246,0) 70%);
        border: 0;
    }
    html body :is(.ev-hero, .oui-hero-status)::before,
    html body :is(.ev-hero, .oui-hero-status)::after { display: none; }
    html body .oui-hero { padding: 44px 24px 28px; }
    html body .ev-hero { padding: 72px 24px 88px; text-align: center; }
    html body .ev-hero-inner { display: flex; flex-direction: column; align-items: center; }

    /* Type */
    html body :is(.oui-page-label, .ev-hero-label, .oui-hero-label-status) { color: #3478F6; }
    html body :is(.oui-page-title, .ev-hero-title, .oui-hero-title-status) {
        font-family: 'Fraunces', serif; font-weight: 400; letter-spacing: -0.02em; color: var(--ink);
    }
    html body .oui-page-title { font-size: 34px; }
    html body .ev-hero-title { font-size: 52px; line-height: 1.08; max-width: 720px; }
    html body :is(.oui-page-desc, .ev-hero-desc, .oui-hero-desc-status) { color: var(--ink-muted); }
    html body .ev-hero-desc { margin-left: auto; margin-right: auto; }

    /* Pills on the events hero */
    html body .ev-hero-label { background: rgba(52,120,246,0.08); border-color: rgba(52,120,246,0.18); }
    html body .ev-hero-badges { justify-content: center; }
    html body .ev-hero-badge {
        background: var(--card); color: var(--ink-mid);
        border: 1px solid rgba(0,0,0,0.08); backdrop-filter: none;
        box-shadow: 0 1px 2px rgba(16,24,40,0.04);
    }
    html body .ev-hero-badge svg { color: #3478F6; }

    /* Cards */
    html body :is(.oui-card, .oui-status-card, .ev-search-card, .ev-card, .ev-how, .oui-empty, .ev-empty) {
        background: var(--card);
        border: 1px solid rgba(0,0,0,0.07);
        box-shadow: 0 1px 2px rgba(16,24,40,0.04), 0 12px 32px -14px rgba(16,24,40,0.12);
    }
    html body :is(.oui-card, .oui-status-card) { border-radius: 20px; }
    html body .ev-search-card { border-radius: 18px; }
    html body :is(.oui-card-title, .oui-section-head h3) { color: var(--ink); }

    /* Fields: sentence-case labels, bordered inputs */
    html body .oui-label { font-size: 13px; font-weight: 500; letter-spacing: 0; text-transform: none; color: var(--ink-mid); }
    html body :is(.oui-input, .oui-select, .oui-textarea) {
        background: var(--card); color: var(--ink);
        border: 1px solid rgba(0,0,0,0.12); border-radius: 12px; padding: 12px 14px;
    }
    html body :is(.oui-input, .oui-select, .oui-textarea):hover { border-color: rgba(0,0,0,0.2); }
    html body :is(.oui-input, .oui-select, .oui-textarea):focus { border-color: #3478F6; box-shadow: 0 0 0 4px rgba(52,120,246,0.12); }
    html body :is(.ev-search-input-wrap, .oui-search-field) { background: var(--card); border: 1px solid rgba(0,0,0,0.12); border-radius: 12px; }
    html body :is(.ev-search-input-wrap, .oui-search-field):focus-within { border-color: #3478F6; box-shadow: 0 0 0 4px rgba(52,120,246,0.12); }

    /* Buttons */
    html body :is(.oui-btn-primary, .oui-search-btn, .ev-search-btn, .oui-btn-download) {
        border-radius: 12px; font-weight: 600;
        box-shadow: 0 1px 2px rgba(16,24,40,0.08), inset 0 1px 0 rgba(255,255,255,0.15);
    }

    /* Dark mode */
    [data-theme="dark"] body :is(.oui-hero, .ev-hero, .oui-hero-status) {
        background: radial-gradient(60% 140% at 50% 0%, rgba(52,120,246,0.18) 0%, rgba(52,120,246,0) 70%);
    }
    [data-theme="dark"] body :is(.oui-card, .oui-status-card, .ev-search-card, .ev-card, .ev-how, .oui-empty, .ev-empty, .ev-hero-badge) { border-color: rgba(255,255,255,0.08); box-shadow: none; }
    [data-theme="dark"] body :is(.oui-input, .oui-select, .oui-textarea, .ev-search-input-wrap, .oui-search-field) { border-color: rgba(255,255,255,0.12); }

    @media (max-width: 640px) {
        html body .oui-hero { padding: 32px 18px 20px; }
        html body .oui-page-title { font-size: 28px; }
        html body .ev-hero { padding: 48px 20px 76px; }
        html body .ev-hero-title { font-size: 34px; }
    }
</style>
