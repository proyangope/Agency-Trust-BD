@extends('layouts.app')
@section('title', 'Login | AgencyTrust BD')
@section('content')
<main class="mx-auto grid min-h-[70vh] max-w-6xl items-center gap-10 px-5 py-16 md:grid-cols-2">
    <div class="rounded-3xl bg-slate-950 p-10 text-white"><p class="text-sm font-bold text-teal-300">WELCOME BACK</p><h1 class="mt-3 text-4xl font-black">Continue to your trusted network.</h1></div>
    <form method="POST" action="{{ route('login') }}" class="rounded-3xl border border-slate-200 bg-white p-8 shadow-xl">@csrf
        <h2 class="text-2xl font-black">Sign in</h2>
        @if($errors->any())<p class="mt-4 rounded-lg bg-red-50 p-3 text-sm text-red-700">{{ $errors->first() }}</p>@endif
        <label class="mt-6 block text-sm font-bold">Email<input name="email" type="email" value="{{ old('email') }}" required class="mt-2 w-full rounded-xl border-slate-200 px-4 py-3"></label>
        <label class="mt-4 block text-sm font-bold">Password<input name="password" type="password" required class="mt-2 w-full rounded-xl border-slate-200 px-4 py-3"></label>
        <button class="mt-6 w-full rounded-xl bg-teal-600 px-4 py-3 font-bold text-white">Login</button>
        <p class="mt-5 text-center text-sm text-slate-500">New here? <a href="{{ route('register') }}" class="font-bold text-teal-700">Create an account</a></p>
    </form>
</main>
@endsection
