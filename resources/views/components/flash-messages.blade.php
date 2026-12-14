@if (session('success') || session('warning') || session('info') || session('error') || session('status') || $errors->any())
    <div class="space-y-2 mb-4" x-data="{ open: true }" x-show="open">
        @foreach (['success' => 'bg-emerald-50 border-emerald-200 text-emerald-800', 'status' => 'bg-emerald-50 border-emerald-200 text-emerald-800', 'info' => 'bg-sky-50 border-sky-200 text-sky-800', 'warning' => 'bg-amber-50 border-amber-200 text-amber-900', 'error' => 'bg-rose-50 border-rose-200 text-rose-800'] as $key => $classes)
            @if (session($key))
                <div class="flex items-center justify-between gap-3 px-4 py-3 rounded-xl border {{ $classes }} text-sm font-medium">
                    <span>{{ session($key) }}</span>
                    <button @click="open = false" type="button" class="text-xs underline opacity-75 hover:opacity-100">Dismiss</button>
                </div>
            @endif
        @endforeach

        @if ($errors->any())
            <div class="px-4 py-3 rounded-xl border bg-rose-50 border-rose-200 text-rose-800 text-sm">
                <p class="font-semibold mb-1">Please fix the following errors:</p>
                <ul class="list-disc list-inside space-y-0.5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>
@endif
