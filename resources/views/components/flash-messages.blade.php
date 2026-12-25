@php
    $flashMap = [
        'success' => [
            'box' => 'bg-white/95 dark:bg-slate-900/95 border-emerald-200 dark:border-emerald-800 text-emerald-900 dark:text-emerald-200 shadow-lg shadow-emerald-950/10 dark:shadow-slate-950/50',
            'badge' => 'bg-emerald-100 dark:bg-emerald-950 text-emerald-600 dark:text-emerald-400',
            'bar' => 'bg-emerald-500 dark:bg-emerald-400',
        ],
        'status' => [
            'box' => 'bg-white/95 dark:bg-slate-900/95 border-emerald-200 dark:border-emerald-800 text-emerald-900 dark:text-emerald-200 shadow-lg shadow-emerald-950/10 dark:shadow-slate-950/50',
            'badge' => 'bg-emerald-100 dark:bg-emerald-950 text-emerald-600 dark:text-emerald-400',
            'bar' => 'bg-emerald-500 dark:bg-emerald-400',
        ],
        'info' => [
            'box' => 'bg-white/95 dark:bg-slate-900/95 border-sky-200 dark:border-sky-800 text-sky-900 dark:text-sky-200 shadow-lg shadow-sky-950/10 dark:shadow-slate-950/50',
            'badge' => 'bg-sky-100 dark:bg-sky-950 text-sky-600 dark:text-sky-400',
            'bar' => 'bg-sky-500 dark:bg-sky-400',
        ],
        'warning' => [
            'box' => 'bg-white/95 dark:bg-slate-900/95 border-amber-200 dark:border-amber-800 text-amber-900 dark:text-amber-200 shadow-lg shadow-amber-950/10 dark:shadow-slate-950/50',
            'badge' => 'bg-amber-100 dark:bg-amber-950 text-amber-600 dark:text-amber-400',
            'bar' => 'bg-amber-500 dark:bg-amber-400',
        ],
        'error' => [
            'box' => 'bg-white/95 dark:bg-slate-900/95 border-rose-200 dark:border-rose-800 text-rose-900 dark:text-rose-200 shadow-lg shadow-rose-950/10 dark:shadow-slate-950/50',
            'badge' => 'bg-rose-100 dark:bg-rose-950 text-rose-600 dark:text-rose-400',
            'bar' => 'bg-rose-500 dark:bg-rose-400',
        ],
    ];
    $hasFlash = collect(array_keys($flashMap))->contains(fn ($key) => session()->has($key));
@endphp

@if ($hasFlash)
    <template x-teleport="body">
        <div role="region" aria-label="Notifications" aria-live="polite"
            class="fixed top-20 right-4 z-50 flex flex-col gap-2.5 w-[min(24rem,calc(100vw-2rem))] pointer-events-none">
            @foreach ($flashMap as $key => $style)
                @if (session($key))
                    <div
                        x-data="{
                            show: true,
                            paused: false,
                            remaining: 4500,
                            startedAt: 0,
                            timer: null,
                            init() { this.start(); },
                            start() {
                                if (!this.show || this.paused) return;
                                clearTimeout(this.timer);
                                this.startedAt = Date.now();
                                this.timer = setTimeout(() => { this.show = false; }, this.remaining);
                            },
                            pause() {
                                if (this.paused) return;
                                this.paused = true;
                                clearTimeout(this.timer);
                                if (this.startedAt) {
                                    this.remaining = Math.max(400, this.remaining - (Date.now() - this.startedAt));
                                }
                            },
                            resume() {
                                if (!this.paused) return;
                                this.paused = false;
                                this.start();
                            }
                        }"
                        x-show="show"
                        x-cloak
                        @mouseenter="pause()"
                        @mouseleave="resume()"
                        @focusin="pause()"
                        @focusout="resume()"
                        x-transition:leave="transition ease-in duration-200"
                        x-transition:leave-start="opacity-100 translate-x-0 scale-100"
                        x-transition:leave-end="opacity-0 translate-x-4 scale-95"
                        class="toast-item toast-enter pointer-events-auto relative overflow-hidden rounded-2xl border backdrop-blur-md {{ $style['box'] }}"
                    >
                        <div class="flex items-start gap-3 px-4 py-3.5 text-sm font-medium">
                            <span class="mt-0.5 inline-flex h-6 w-6 shrink-0 items-center justify-center rounded-lg {{ $style['badge'] }}" aria-hidden="true">
                                @if ($key === 'error')
                                    <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 18a8 8 0 1 0 0-16 8 8 0 0 0 0 16ZM8.28 7.22a.75.75 0 0 0-1.06 1.06L8.94 10l-1.72 1.72a.75.75 0 1 0 1.06 1.06L10 11.06l1.72 1.72a.75.75 0 1 0 1.06-1.06L11.06 10l1.72-1.72a.75.75 0 0 0-1.06-1.06L10 8.94 8.28 7.22Z" clip-rule="evenodd" /></svg>
                                @elseif ($key === 'warning')
                                    <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M8.485 2.495c.673-1.167 2.357-1.167 3.03 0l6.28 10.875c.673 1.167-.17 2.625-1.516 2.625H3.72c-1.347 0-2.189-1.458-1.515-2.625L8.485 2.495ZM10 5a.75.75 0 0 1 .75.75v3.5a.75.75 0 0 1-1.5 0v-3.5A.75.75 0 0 1 10 5Zm0 9a1 1 0 1 0 0-2 1 1 0 0 0 0 2Z" clip-rule="evenodd" /></svg>
                                @elseif ($key === 'info')
                                    <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M18 10a8 8 0 1 1-16 0 8 8 0 0 1 16 0Zm-7-4a1 1 0 1 1-2 0 1 1 0 0 1 2 0ZM9 9a.75.75 0 0 0 0 1.5h.253a.25.25 0 0 1 .244.304l-.459 2.066A1.75 1.75 0 0 0 10.747 15H11a.75.75 0 0 0 0-1.5h-.253a.25.25 0 0 1-.244-.304l.459-2.066A1.75 1.75 0 0 0 9.253 9H9Z" clip-rule="evenodd" /></svg>
                                @else
                                    <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 18a8 8 0 1 0 0-16 8 8 0 0 0 0 16Zm3.857-9.809a.75.75 0 0 0-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 1 0-1.06 1.061l2.5 2.5a.75.75 0 0 0 1.137-.089l4-5.5Z" clip-rule="evenodd" /></svg>
                                @endif
                            </span>

                            <span class="flex-1 leading-snug pt-0.5">{{ session($key) }}</span>

                            <button @click="show = false" type="button" aria-label="Dismiss notification"
                                class="shrink-0 rounded-lg p-1 opacity-70 hover:opacity-100 hover:bg-slate-900/5 dark:hover:bg-white/10 transition-colors">
                                <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                    <path d="M6.28 5.22a.75.75 0 0 0-1.06 1.06L8.94 10l-3.72 3.72a.75.75 0 1 0 1.06 1.06L10 11.06l3.72 3.72a.75.75 0 1 0 1.06-1.06L11.06 10l3.72-3.72a.75.75 0 0 0-1.06-1.06L10 8.94 6.28 5.22Z" />
                                </svg>
                            </button>
                        </div>

                        <div class="h-0.5 w-full bg-slate-200/70 dark:bg-slate-800">
                            <div class="toast-progress-bar h-full {{ $style['bar'] }}"></div>
                        </div>
                    </div>
                @endif
            @endforeach
        </div>
    </template>
@endif

@if ($errors->any())
    <div class="mb-4 px-4 py-3 rounded-xl border bg-rose-50 dark:bg-rose-950/60 border-rose-200 dark:border-rose-800 text-rose-800 dark:text-rose-200 text-sm">
        <p class="font-semibold mb-1">Please fix the following errors:</p>
        <ul class="list-disc list-inside space-y-0.5">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
