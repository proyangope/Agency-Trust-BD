@extends('layouts.app')

@section('title', 'Platform Settings')

@section('content')
<main class="mx-auto max-w-6xl px-5 py-12">
    <a href="{{ route('admin.dashboard') }}" class="text-sm font-bold text-cyan-300">← Admin dashboard</a>

    <div class="mt-5">
        <p class="text-xs font-bold uppercase tracking-[0.24em] text-cyan-300">Platform control</p>
        <h1 class="mt-2 text-4xl font-black">Website settings</h1>
        <p class="mt-3 text-sm text-slate-500">Manage public contact details, social channels, footer content and platform features.</p>
    </div>

    <form method="POST" action="{{ route('admin.settings.update') }}" class="mt-8 grid gap-6">
        @csrf

        <section class="rounded-3xl border border-white/8 bg-white/[0.025] p-6 md:p-8">
            <h2 class="text-xl font-black">Brand and footer</h2>
            <div class="mt-6 grid gap-5 md:grid-cols-2">
                <label class="text-sm font-bold">Website name
                    <input name="site_name" value="{{ old('site_name', $settings['site_name']) }}" required class="mt-2 w-full rounded-xl border-slate-200 px-4 py-3">
                </label>
                <label class="text-sm font-bold">Copyright text
                    <input name="copyright_text" value="{{ old('copyright_text', $settings['copyright_text']) }}" required class="mt-2 w-full rounded-xl border-slate-200 px-4 py-3">
                </label>
                <label class="text-sm font-bold md:col-span-2">Footer description
                    <textarea name="footer_description" required maxlength="500" class="mt-2 min-h-24 w-full rounded-xl border-slate-200 px-4 py-3">{{ old('footer_description', $settings['footer_description']) }}</textarea>
                </label>
            </div>
        </section>

        <section class="rounded-3xl border border-white/8 bg-white/[0.025] p-6 md:p-8">
            <h2 class="text-xl font-black">Support contact</h2>
            <div class="mt-6 grid gap-5 md:grid-cols-3">
                <label class="text-sm font-bold">Support email
                    <input type="email" name="support_email" value="{{ old('support_email', $settings['support_email']) }}" required class="mt-2 w-full rounded-xl border-slate-200 px-4 py-3">
                </label>
                <label class="text-sm font-bold">Support phone
                    <input name="support_phone" value="{{ old('support_phone', $settings['support_phone']) }}" required class="mt-2 w-full rounded-xl border-slate-200 px-4 py-3">
                </label>
                <label class="text-sm font-bold">Office address
                    <input name="address" value="{{ old('address', $settings['address']) }}" required class="mt-2 w-full rounded-xl border-slate-200 px-4 py-3">
                </label>
            </div>
        </section>

        <section class="rounded-3xl border border-white/8 bg-white/[0.025] p-6 md:p-8">
            <h2 class="text-xl font-black">Social and messaging channels</h2>
            <div class="mt-6 grid gap-5 md:grid-cols-2">
                @foreach([
                    'facebook_url' => 'Facebook',
                    'instagram_url' => 'Instagram',
                    'linkedin_url' => 'LinkedIn',
                    'youtube_url' => 'YouTube',
                    'whatsapp_url' => 'WhatsApp',
                ] as $field => $label)
                    <label class="text-sm font-bold">{{ $label }} URL
                        <input type="url" name="{{ $field }}" value="{{ old($field, $settings[$field]) }}" placeholder="https://" class="mt-2 w-full rounded-xl border-slate-200 px-4 py-3">
                    </label>
                @endforeach
            </div>
        </section>

        <section class="rounded-3xl border border-white/8 bg-white/[0.025] p-6 md:p-8">
            <h2 class="text-xl font-black">Footer pages</h2>
            <p class="mt-2 text-sm text-slate-500">Edit the titles and full content shown by the public footer links.</p>
            <div class="mt-6 grid gap-6">
                <div class="grid gap-4 rounded-2xl border border-white/8 p-5">
                    <label class="text-sm font-bold">Privacy policy title
                        <input name="privacy_title" value="{{ old('privacy_title', $settings['privacy_title']) }}" required maxlength="150" class="mt-2 w-full rounded-xl border-slate-200 px-4 py-3">
                    </label>
                    <label class="text-sm font-bold">Privacy policy content
                        <textarea name="privacy_content" required maxlength="10000" class="mt-2 min-h-40 w-full rounded-xl border-slate-200 px-4 py-3">{{ old('privacy_content', $settings['privacy_content']) }}</textarea>
                    </label>
                </div>
                <div class="grid gap-4 rounded-2xl border border-white/8 p-5">
                    <label class="text-sm font-bold">Terms of service title
                        <input name="terms_title" value="{{ old('terms_title', $settings['terms_title']) }}" required maxlength="150" class="mt-2 w-full rounded-xl border-slate-200 px-4 py-3">
                    </label>
                    <label class="text-sm font-bold">Terms of service content
                        <textarea name="terms_content" required maxlength="10000" class="mt-2 min-h-40 w-full rounded-xl border-slate-200 px-4 py-3">{{ old('terms_content', $settings['terms_content']) }}</textarea>
                    </label>
                </div>
                <div class="grid gap-4 rounded-2xl border border-white/8 p-5">
                    <label class="text-sm font-bold">Scam reporting title
                        <input name="scam_title" value="{{ old('scam_title', $settings['scam_title']) }}" required maxlength="150" class="mt-2 w-full rounded-xl border-slate-200 px-4 py-3">
                    </label>
                    <label class="text-sm font-bold">Scam reporting content
                        <textarea name="scam_content" required maxlength="10000" class="mt-2 min-h-40 w-full rounded-xl border-slate-200 px-4 py-3">{{ old('scam_content', $settings['scam_content']) }}</textarea>
                    </label>
                </div>
            </div>
        </section>

        <section class="rounded-3xl border border-white/8 bg-white/[0.025] p-6 md:p-8">
            <h2 class="text-xl font-black">Feature controls</h2>
            <div class="mt-6 grid gap-4 md:grid-cols-3">
                <label class="flex items-start gap-3 rounded-2xl border border-white/8 p-4">
                    <input type="checkbox" name="enable_public_reviews" value="1" {{ $settings['enable_public_reviews'] === '1' ? 'checked' : '' }} class="mt-1">
                    <span><b class="block text-sm">Public reviews</b><small class="mt-1 block text-slate-500">Allow clients to submit agency reviews.</small></span>
                </label>
                <label class="flex items-start gap-3 rounded-2xl border border-white/8 p-4">
                    <input type="checkbox" name="enable_scam_reports" value="1" {{ $settings['enable_scam_reports'] === '1' ? 'checked' : '' }} class="mt-1">
                    <span><b class="block text-sm">Scam reports</b><small class="mt-1 block text-slate-500">Allow users to report agencies privately.</small></span>
                </label>
                <label class="flex items-start gap-3 rounded-2xl border border-white/8 p-4">
                    <input type="checkbox" name="show_directory_stats" value="1" {{ $settings['show_directory_stats'] === '1' ? 'checked' : '' }} class="mt-1">
                    <span><b class="block text-sm">Directory statistics</b><small class="mt-1 block text-slate-500">Show platform totals on public pages.</small></span>
                </label>
            </div>
        </section>

        @if($errors->any())
            <div class="rounded-xl border border-red-400/20 bg-red-400/8 px-4 py-3 text-sm text-red-300">
                {{ $errors->first() }}
            </div>
        @endif

        <div class="flex justify-end">
            <button type="submit" class="rounded-xl bg-gradient-to-r from-cyan-300 to-violet-400 px-6 py-3 font-black text-slate-950">
                Save platform settings
            </button>
        </div>
    </form>
</main>
@endsection
