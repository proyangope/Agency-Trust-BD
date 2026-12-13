@extends('layouts.app')
@section('title', 'Register | AgencyTrust BD')
@section('content')
<main class="mx-auto max-w-3xl px-5 py-16">
    <form method="POST" action="{{ route('register') }}" class="rounded-3xl border border-slate-200 bg-white p-8 shadow-xl">@csrf
        <h1 class="text-3xl font-black">Create your account</h1>
        @if($errors->any())<div class="mt-4 rounded-lg bg-red-50 p-3 text-sm text-red-700">{{ $errors->first() }}</div>@endif
        <div class="mt-6 grid gap-4 md:grid-cols-2">
            <label class="text-sm font-bold">Full name<input name="name" value="{{ old('name') }}" required class="mt-2 w-full rounded-xl border-slate-200 px-4 py-3"></label>
            <label class="text-sm font-bold">Phone<input name="phone" value="{{ old('phone') }}" required class="mt-2 w-full rounded-xl border-slate-200 px-4 py-3"></label>
            <label class="text-sm font-bold">Email<input name="email" type="email" value="{{ old('email') }}" required class="mt-2 w-full rounded-xl border-slate-200 px-4 py-3"></label>
            <label class="text-sm font-bold">Account type<select name="role" id="role" class="mt-2 w-full rounded-xl border-slate-200 px-4 py-3"><option value="STUDENT">Student</option><option value="WORKER">Worker</option><option value="AGENCY">Agency</option></select></label>
            <label class="hidden text-sm font-bold md:col-span-2" id="agency-name-label">Agency name<input name="agency_name" class="mt-2 w-full rounded-xl border-slate-200 px-4 py-3"></label>
            <label class="text-sm font-bold">Password<input name="password" type="password" required class="mt-2 w-full rounded-xl border-slate-200 px-4 py-3"></label>
            <label class="text-sm font-bold">Confirm password<input name="password_confirmation" type="password" required class="mt-2 w-full rounded-xl border-slate-200 px-4 py-3"></label>
        </div>
        <button class="mt-6 w-full rounded-xl bg-teal-600 px-4 py-3 font-bold text-white">Create account</button>
    </form>
</main>
<script>document.getElementById('role').addEventListener('change',e=>document.getElementById('agency-name-label').classList.toggle('hidden',e.target.value!=='AGENCY'))</script>
@endsection
