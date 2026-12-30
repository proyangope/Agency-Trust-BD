@props([
    'passwordId' => 'password',
    'confirmId' => 'password_confirmation',
    'matchId' => 'password-match-feedback',
])

@php
    $rootId = 'pw-strength-' . $passwordId;
@endphp

<div id="{{ $rootId }}" class="mt-2.5 space-y-2" data-pw-strength-root data-password-id="{{ $passwordId }}" data-confirm-id="{{ $confirmId }}" data-match-id="{{ $matchId }}">
    <div class="space-y-1">
        <div class="flex items-center justify-between text-[11px]">
            <span class="font-medium text-slate-500 dark:text-slate-400">Password strength</span>
            <span data-strength-label class="font-semibold text-slate-400 dark:text-slate-500">Enter a password</span>
        </div>
        <div class="grid grid-cols-5 gap-1.5" aria-hidden="true">
            <div data-segment="1" class="h-1.5 rounded-full bg-slate-200 dark:bg-slate-800 transition-colors duration-200"></div>
            <div data-segment="2" class="h-1.5 rounded-full bg-slate-200 dark:bg-slate-800 transition-colors duration-200"></div>
            <div data-segment="3" class="h-1.5 rounded-full bg-slate-200 dark:bg-slate-800 transition-colors duration-200"></div>
            <div data-segment="4" class="h-1.5 rounded-full bg-slate-200 dark:bg-slate-800 transition-colors duration-200"></div>
            <div data-segment="5" class="h-1.5 rounded-full bg-slate-200 dark:bg-slate-800 transition-colors duration-200"></div>
        </div>
    </div>

    <ul class="grid grid-cols-1 sm:grid-cols-2 gap-x-3 gap-y-1 text-[11px]" aria-label="Password requirements">
        @foreach ([
            'length' => 'At least 8 characters',
            'upper' => 'One uppercase letter (A–Z)',
            'lower' => 'One lowercase letter (a–z)',
            'number' => 'One number (0–9)',
            'symbol' => 'One special character (e.g., !@#$%^&*)',
        ] as $ruleKey => $ruleLabel)
            <li data-rule="{{ $ruleKey }}" class="flex items-center gap-1.5 text-slate-500 dark:text-slate-400 transition-colors duration-150">
                <svg data-icon-pending class="h-3.5 w-3.5 shrink-0 text-slate-400 dark:text-slate-500" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <circle cx="10" cy="10" r="6.5" />
                </svg>
                <svg data-icon-pass class="hidden h-3.5 w-3.5 shrink-0 text-emerald-600 dark:text-emerald-400" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 1 0 0-16 8 8 0 0 0 0 16Zm3.857-9.809a.75.75 0 0 0-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 1 0-1.06 1.061l2.5 2.5a.75.75 0 0 0 1.137-.089l4-5.5Z" clip-rule="evenodd" />
                </svg>
                <span>{{ $ruleLabel }}</span>
            </li>
        @endforeach
    </ul>
</div>

@once
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const checkRules = (value) => ({
                length: value.length >= 8,
                upper: /\p{Lu}/u.test(value),
                lower: /\p{Ll}/u.test(value),
                number: /\p{N}/u.test(value),
                symbol: /[\p{P}\p{S}]/u.test(value),
            });

            const levels = {
                0: { text: 'Enter a password', labelClass: 'text-slate-400 dark:text-slate-500', bars: 0, barClass: '' },
                1: { text: 'Weak', labelClass: 'text-rose-600 dark:text-rose-400', bars: 1, barClass: 'bg-rose-500' },
                2: { text: 'Weak', labelClass: 'text-rose-600 dark:text-rose-400', bars: 2, barClass: 'bg-rose-500' },
                3: { text: 'Fair', labelClass: 'text-amber-600 dark:text-amber-400', bars: 3, barClass: 'bg-amber-500' },
                4: { text: 'Good', labelClass: 'text-sky-600 dark:text-sky-400', bars: 4, barClass: 'bg-sky-500' },
                5: { text: 'Strong', labelClass: 'text-emerald-600 dark:text-emerald-400', bars: 5, barClass: 'bg-emerald-500' },
            };

            const inactiveBar = 'h-1.5 rounded-full bg-slate-200 dark:bg-slate-800 transition-colors duration-200';
            const checkSvg = '<svg class="h-3.5 w-3.5 shrink-0" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M10 18a8 8 0 1 0 0-16 8 8 0 0 0 0 16Zm3.857-9.809a.75.75 0 0 0-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 1 0-1.06 1.061l2.5 2.5a.75.75 0 0 0 1.137-.089l4-5.5Z" clip-rule="evenodd" /></svg>';
            const mismatchSvg = '<svg class="h-3.5 w-3.5 shrink-0" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M10 18a8 8 0 1 0 0-16 8 8 0 0 0 0 16ZM8.28 7.22a.75.75 0 0 0-1.06 1.06L8.94 10l-1.72 1.72a.75.75 0 1 0 1.06 1.06L10 11.06l1.72 1.72a.75.75 0 1 0 1.06-1.06L11.06 10l1.72-1.72a.75.75 0 0 0-1.06-1.06L10 8.94 8.28 7.22Z" clip-rule="evenodd" /></svg>';

            document.querySelectorAll('[data-pw-strength-root]').forEach((root) => {
                const pwInput = document.getElementById(root.dataset.passwordId);
                const confirmInput = document.getElementById(root.dataset.confirmId);
                const matchEl = document.getElementById(root.dataset.matchId);
                const labelEl = root.querySelector('[data-strength-label]');
                const segments = [...root.querySelectorAll('[data-segment]')];
                const ruleEls = [...root.querySelectorAll('[data-rule]')];

                if (!pwInput) return;

                const updateStrength = () => {
                    const value = pwInput.value || '';
                    const results = checkRules(value);
                    const score = value.length === 0 ? 0 : Object.values(results).filter(Boolean).length;
                    const level = levels[score];

                    if (labelEl) {
                        labelEl.textContent = level.text;
                        labelEl.className = 'font-semibold ' + level.labelClass;
                    }

                    segments.forEach((seg, idx) => {
                        seg.className = idx < level.bars
                            ? 'h-1.5 rounded-full transition-colors duration-200 ' + level.barClass
                            : inactiveBar;
                    });

                    ruleEls.forEach((item) => {
                        const passed = Boolean(results[item.dataset.rule]);
                        const pendingIcon = item.querySelector('[data-icon-pending]');
                        const passIcon = item.querySelector('[data-icon-pass]');

                        if (passed) {
                            item.classList.remove('text-slate-500', 'dark:text-slate-400');
                            item.classList.add('text-emerald-700', 'dark:text-emerald-300', 'font-medium');
                            pendingIcon?.classList.add('hidden');
                            passIcon?.classList.remove('hidden');
                        } else {
                            item.classList.remove('text-emerald-700', 'dark:text-emerald-300', 'font-medium');
                            item.classList.add('text-slate-500', 'dark:text-slate-400');
                            pendingIcon?.classList.remove('hidden');
                            passIcon?.classList.add('hidden');
                        }
                    });
                };

                const updateMatch = () => {
                    if (!confirmInput || !matchEl) return;
                    const confirmVal = confirmInput.value || '';
                    if (confirmVal.length === 0) {
                        matchEl.classList.add('hidden');
                        matchEl.innerHTML = '';
                        return;
                    }

                    const matches = confirmVal === (pwInput.value || '');
                    matchEl.classList.remove('hidden', 'text-emerald-600', 'dark:text-emerald-400', 'text-rose-600', 'dark:text-rose-400');
                    if (matches) {
                        matchEl.classList.add('text-emerald-600', 'dark:text-emerald-400');
                        matchEl.innerHTML = checkSvg + '<span>Passwords match</span>';
                    } else {
                        matchEl.classList.add('text-rose-600', 'dark:text-rose-400');
                        matchEl.innerHTML = mismatchSvg + '<span>Passwords do not match</span>';
                    }
                };

                const syncAll = () => {
                    updateStrength();
                    updateMatch();
                };

                pwInput.addEventListener('input', syncAll);
                pwInput.addEventListener('change', syncAll);
                if (confirmInput) {
                    confirmInput.addEventListener('input', updateMatch);
                    confirmInput.addEventListener('change', updateMatch);
                }
                syncAll();
            });
        });
    </script>
@endonce
