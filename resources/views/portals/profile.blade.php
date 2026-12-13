@extends('layouts.app')
@section('title', 'My Profile')
@section('content')
<main class="mx-auto max-w-5xl px-5 py-12">
    <a href="{{ route('dashboard') }}" class="text-sm font-bold text-cyan-300">← Back to dashboard</a>

    @if(auth()->user()->role === 'STUDENT')
        <form method="POST" action="{{ route('profile.student') }}" class="mt-5 rounded-3xl border border-white/8 bg-white/[0.025] p-8">
            @csrf
            <h1 class="text-3xl font-black">Student profile</h1>
            <h2 class="mt-8 font-black">Destination preferences</h2>
            <div class="mt-4 grid gap-4 md:grid-cols-2">
                @foreach(['target_country' => 'Target country', 'expected_intake' => 'Expected intake', 'budget' => 'Estimated budget', 'intended_major' => 'Intended major', 'funding_interest' => 'Funding interest'] as $field => $label)
                    <label class="text-sm font-bold">{{ $label }}<input name="{{ $field }}" value="{{ $profile->{$field} ?? '' }}" class="mt-2 w-full rounded-xl border-slate-200 px-4 py-3"></label>
                @endforeach
            </div>
            <h2 class="mt-8 font-black">Academic background</h2>
            <div class="mt-4 grid gap-4 md:grid-cols-2">
                @foreach(['latest_degree' => 'Latest degree', 'institution_name' => 'Institution', 'ssc_gpa' => 'SSC GPA', 'hsc_gpa' => 'HSC GPA', 'cgpa' => 'Honours CGPA', 'graduation_year' => 'Graduation year'] as $field => $label)
                    <label class="text-sm font-bold">{{ $label }}<input name="{{ $field }}" value="{{ $profile->{$field} ?? '' }}" class="mt-2 w-full rounded-xl border-slate-200 px-4 py-3"></label>
                @endforeach
            </div>
            <h2 class="mt-8 font-black">English and general details</h2>
            <div class="mt-4 grid gap-4 md:grid-cols-2">
                @foreach(['test_type' => 'Test type', 'ielts_score' => 'Overall score', 'moi_status' => 'MOI status', 'study_gap' => 'Study gap', 'current_occupation' => 'Current occupation', 'passport_status' => 'Passport status', 'current_city' => 'Current city'] as $field => $label)
                    <label class="text-sm font-bold">{{ $label }}<input name="{{ $field }}" value="{{ $profile->{$field} ?? '' }}" class="mt-2 w-full rounded-xl border-slate-200 px-4 py-3"></label>
                @endforeach
            </div>
            <label class="mt-4 block text-sm font-bold">Additional notes<textarea name="additional_notes" class="mt-2 w-full rounded-xl border-slate-200 px-4 py-3">{{ $profile->additional_notes ?? '' }}</textarea></label>
            <button class="mt-6 rounded-xl bg-gradient-to-r from-cyan-300 to-violet-400 px-6 py-3 font-black text-slate-950">Save profile</button>
        </form>
    @else
        <form method="POST" action="{{ route('profile.worker') }}" class="mt-5 rounded-3xl border border-white/8 bg-white/[0.025] p-8">
            @csrf
            <h1 class="text-3xl font-black">Worker profile</h1>
            <div class="mt-6 grid gap-4 md:grid-cols-2">
                @foreach(['preferred_country' => 'Preferred country', 'job_skill' => 'Job skill', 'experience' => 'Experience', 'passport_status' => 'Passport status'] as $field => $label)
                    <label class="text-sm font-bold">{{ $label }}<input name="{{ $field }}" value="{{ $profile->{$field} ?? '' }}" required class="mt-2 w-full rounded-xl border-slate-200 px-4 py-3"></label>
                @endforeach
            </div>
            <button class="mt-6 rounded-xl bg-gradient-to-r from-cyan-300 to-violet-400 px-6 py-3 font-black text-slate-950">Save profile</button>
        </form>
    @endif
</main>
@endsection
