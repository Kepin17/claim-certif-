{{-- Six-box OTP field. Posts as `otp` with its form and submits it once all 6 digits are in. --}}
@once
<style>
    .otp-boxes { display: flex; justify-content: center; gap: 10px; }
    .otp-box {
        flex: 1 1 0; min-width: 0; max-width: 56px; height: 64px;
        text-align: center;
        font-size: 26px; font-weight: 700;
        font-family: 'Geist', sans-serif;
        color: var(--ink);
        background: var(--surface);
        border: 1.5px solid rgba(0,0,0,0.08);
        border-radius: 12px;
        outline: none;
        padding: 0;
        caret-color: #3478F6;
        transition: border-color 0.15s, box-shadow 0.15s, background 0.15s;
    }
    .otp-box:focus {
        background: var(--card);
        border-color: #3478F6;
        box-shadow: 0 0 0 4px rgba(52,120,246,0.14);
    }
    .otp-box.filled { background: var(--card); border-color: rgba(52,120,246,0.45); }
    .otp-box.filled { animation: otp-pop 0.28s cubic-bezier(0.34, 1.56, 0.64, 1); }
    .otp-boxes.locked .otp-box { opacity: 0.75; animation: otp-wave 0.9s ease-in-out infinite; }
    .otp-boxes.locked .otp-box:nth-child(2) { animation-delay: 0.08s; }
    .otp-boxes.locked .otp-box:nth-child(3) { animation-delay: 0.16s; }
    .otp-boxes.locked .otp-box:nth-child(4) { animation-delay: 0.24s; }
    .otp-boxes.locked .otp-box:nth-child(5) { animation-delay: 0.32s; }
    .otp-boxes.locked .otp-box:nth-child(6) { animation-delay: 0.40s; }
    .otp-boxes.shake { animation: otp-shake 0.45s ease 0.6s; }
    @keyframes otp-pop   { 0% { transform: scale(0.85); } 60% { transform: scale(1.08); } 100% { transform: none; } }
    @keyframes otp-wave  { 0%, 60%, 100% { transform: none; } 30% { transform: translateY(-6px); } }
    @keyframes otp-shake { 0%, 100% { transform: none; } 20% { transform: translateX(-7px); } 40% { transform: translateX(6px); } 60% { transform: translateX(-4px); } 80% { transform: translateX(2px); } }
    @media (prefers-reduced-motion: reduce) { .otp-box, .otp-boxes { animation: none !important; } }
    .otp-status { margin-top: 14px; text-align: center; font-size: 13px; color: var(--ink-muted); }
    .otp-status.busy { color: #3478F6; font-weight: 600; }
    @media (max-width: 520px) {
        .otp-boxes { gap: 8px; }
        .otp-box { height: 56px; font-size: 22px; }
    }
</style>
@endonce
<input type="hidden" name="otp">
<div class="otp-boxes{{ $errors->has('otp') ? ' shake' : '' }}" role="group" aria-label="Verification code">
    @for($i = 0; $i < 6; $i++)
        <input type="text" class="otp-box" inputmode="numeric" maxlength="6" aria-label="Digit {{ $i + 1 }}"
               @if($i === 0) autocomplete="one-time-code" autofocus @else autocomplete="off" @endif>
    @endfor
</div>
<p class="otp-status" aria-live="polite">Code is checked automatically once all 6 digits are entered.</p>
<script>
    // Six OTP boxes: type, paste or autofill; submits by itself once all 6 digits are in
    (function () {
        const wrap = document.currentScript.previousElementSibling.previousElementSibling;
        const boxes = [...wrap.querySelectorAll('.otp-box')];
        const hidden = wrap.previousElementSibling;
        const status = wrap.nextElementSibling;
        let sent = false;

        function fill(start, digits) {
            digits.split('').forEach((d, k) => { if (boxes[start + k]) boxes[start + k].value = d; });
            boxes.forEach(b => b.classList.toggle('filled', b.value !== ''));
            const code = boxes.map(b => b.value).join('');
            hidden.value = code;
            const next = boxes.find(b => b.value === '');
            (next || boxes[Math.min(start + digits.length, 5)]).focus();
            if (code.length === 6 && !sent) {
                sent = true;
                wrap.classList.add('locked');
                boxes.forEach(b => b.readOnly = true);
                status.textContent = 'Verifying…';
                status.classList.add('busy');
                hidden.form.submit();
            }
        }

        boxes.forEach((box, i) => {
            box.addEventListener('input', () => {
                const digits = box.value.replace(/[^0-9]/g, '');
                box.value = '';
                if (digits) fill(i, digits.slice(0, 6 - i)); else fill(i, '');
            });
            box.addEventListener('keydown', e => {
                if (e.key === 'Backspace' && !box.value && i > 0) {
                    e.preventDefault();
                    boxes[i - 1].value = '';
                    fill(i - 1, '');
                    boxes[i - 1].focus();
                } else if (e.key === 'ArrowLeft' && i > 0) boxes[i - 1].focus();
                else if (e.key === 'ArrowRight' && i < 5) boxes[i + 1].focus();
            });
            box.addEventListener('paste', e => {
                e.preventDefault();
                const digits = (e.clipboardData.getData('text') || '').replace(/[^0-9]/g, '');
                if (digits) fill(i, digits.slice(0, 6 - i));
            });
            box.addEventListener('focus', () => box.select());
        });
    })();
</script>
