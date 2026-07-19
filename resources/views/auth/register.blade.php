@extends('layouts.app')

@section('title', 'Register - Stockroom')

@section('content')
<div class="min-h-screen flex items-center justify-center px-4 py-10">
    <div class="w-full max-w-sm">
        <div class="text-center mb-8">
            <p class="mono text-xs tracking-[0.2em] text-brass uppercase">Stockroom</p>
            <h1 class="text-2xl font-semibold mt-1">Create your account</h1>
            <p class="text-sm text-ink/60 mt-1">New accounts get customer access.</p>
        </div>

        <form method="POST" action="{{ route('register') }}" class="bg-white border border-ink/10 rounded-lg p-6 space-y-4 shadow-sm">
            @csrf

            <div>
                <label for="name" class="block text-sm font-medium mb-1">Full name</label>
                <input id="name" name="name" type="text" value="{{ old('name') }}" required autofocus
                       class="w-full rounded border border-ink/20 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brass/50">
            </div>

            <div>
                <label for="email" class="block text-sm font-medium mb-1">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required
                       class="w-full rounded border border-ink/20 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brass/50">
            </div>

            <div>
                <label for="password" class="block text-sm font-medium mb-1">Password</label>
                <input id="password" name="password" type="password" required
                       class="w-full rounded border border-ink/20 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brass/50">
                <p class="text-xs text-ink/50 mt-1">At least 8 characters, with upper &amp; lower case, a number, and a symbol.</p>
            </div>

            <div>
                <label for="password_confirmation" class="block text-sm font-medium mb-1">Confirm password</label>
                <input id="password_confirmation" name="password_confirmation" type="password" required
                       class="w-full rounded border border-ink/20 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brass/50">
            </div>

            <button type="submit" class="w-full bg-ink text-white rounded py-2 text-sm font-medium hover:bg-ink/90">
                Create account
            </button>
        </form>

        <p class="text-center text-sm text-ink/60 mt-6">
            Already have an account? <a href="{{ route('login') }}" class="text-brass font-medium">Log in</a>
        </p>
    </div>
</div>
@endsection
