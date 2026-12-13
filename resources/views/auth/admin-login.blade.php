@extends('layouts.app')
@section('title', 'Private Admin Login')
@section('content')
<main class="mx-auto max-w-md px-5 py-20">
    <form method="POST" action="{{ route('admin.login') }}" class="rounded-3xl border border-slate-800 bg-slate-950 p-8 text-white">@csrf
        <p class="text-xs font-bold uppercase tracking-widest text-teal-300">Restricted area</p><h1 class="mt-3 text-3xl font-black">Admin sign in</h1>
        @if($errors->any())<p class="mt-4 rounded-lg bg-red-950 p-3 text-sm text-red-300">{{ $errors->first() }}</p>@endif
        <label class="mt-6 block text-sm font-bold">Email<input name="email" type="email" required class="mt-2 w-full rounded-xl border-slate-700 bg-slate-900 px-4 py-3"></label>
        <label class="mt-4 block text-sm font-bold">Password<input name="password" type="password" required class="mt-2 w-full rounded-xl border-slate-700 bg-slate-900 px-4 py-3"></label>
        <button class="mt-6 w-full rounded-xl bg-teal-500 px-4 py-3 font-bold text-slate-950">Sign in securely</button>
    </form>
</main>
@endsection
