@extends('layouts.app')

@section('title', 'Log in - Stockroom')

@section('content')
<div class="min-h-screen flex items-center justify-center px-4">
    <div class="w-full max-w-sm">
        <div class="text-center mb-8">
            <p class="mono text-xs tracking-[0.2em] text-brass uppercase">Stockroom</p>
            <h1 class="text-2xl font-semibold mt-1">Log in to your account</h1>
        </div>

        <form method="POST" action="{{ route('login') }}" class="bg-white border border-ink/10 rounded-lg p-6 space-y-4 shadow-sm">
            @csrf

            <div>
                <label for="email" class="block text-sm font-medium mb-1">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus
                       class="w-full rounded border border-ink/20 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brass/50">
            </div>

            <div>
                <label for="password" class="block text-sm font-medium mb-1">Password</label>
                <input id="password" name="password" type="password" required
                       class="w-full rounded border border-ink/20 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brass/50">
            </div>

            <label class="flex items-center gap-2 text-sm text-ink/70">
                <input type="checkbox" name="remember" class="rounded border-ink/30">
                Remember me
            </label>

            <button type="submit" class="w-full bg-ink text-white rounded py-2 text-sm font-medium hover:bg-ink/90">
                Log in
            </button>
        </form>

        <p class="text-center text-sm text-ink/60 mt-6">
            Don't have an account? <a href="{{ route('register') }}" class="text-brass font-medium">Register</a>
        </p>

        <div class="mt-8 text-xs text-ink/40 text-center leading-relaxed">
            Seeded accounts (change after first login)<br>
            admin@example.com / Admin@1234 &middot; staff@example.com / Staff@1234
        </div>
    </div>
</div>
@endsection
