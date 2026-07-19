<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Stockroom')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
      tailwind.config = {
        theme: {
          extend: {
            colors: {
              ink: '#1C2321',
              slate: { 950: '#0B1220' },
              brass: '#8A6D3B',
              moss: '#3F6C51',
              rust: '#9C4221',
            },
            fontFamily: {
              sans: ['Inter', 'ui-sans-serif', 'system-ui'],
              mono: ['"IBM Plex Mono"', 'ui-monospace', 'monospace'],
            },
          },
        },
      };
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=IBM+Plex+Mono:wght@500;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', ui-sans-serif, system-ui; }
        .mono { font-family: 'IBM Plex Mono', ui-monospace, monospace; }
    </style>
</head>
<body class="bg-[#F5F3EF] text-ink min-h-screen">
@auth
    <div class="flex min-h-screen">
        <aside class="w-60 shrink-0 bg-ink text-[#F5F3EF] flex flex-col">
            <div class="px-5 py-5 border-b border-white/10">
                <p class="mono text-xs tracking-[0.2em] text-brass uppercase">Stockroom</p>
                <p class="text-sm text-white/60 mt-1">{{ ucfirst(auth()->user()->role) }} access</p>
            </div>
            <nav class="flex-1 px-3 py-4 space-y-1 text-sm">
                <a href="{{ route('dashboard') }}" class="block px-3 py-2 rounded hover:bg-white/10 {{ request()->routeIs('dashboard') ? 'bg-white/10 text-brass' : 'text-white/80' }}">Dashboard</a>
                <a href="{{ route('products.index') }}" class="block px-3 py-2 rounded hover:bg-white/10 {{ request()->routeIs('products.*') ? 'bg-white/10 text-brass' : 'text-white/80' }}">Products</a>
                <a href="{{ route('categories.index') }}" class="block px-3 py-2 rounded hover:bg-white/10 {{ request()->routeIs('categories.*') ? 'bg-white/10 text-brass' : 'text-white/80' }}">Categories</a>
                @if(auth()->user()->isAdmin() || auth()->user()->isStaff())
                    <a href="{{ route('movements.index') }}" class="block px-3 py-2 rounded hover:bg-white/10 {{ request()->routeIs('movements.*') ? 'bg-white/10 text-brass' : 'text-white/80' }}">Stock movements</a>
                @endif
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('reports.low-stock') }}" class="block px-3 py-2 rounded hover:bg-white/10 {{ request()->routeIs('reports.*') ? 'bg-white/10 text-brass' : 'text-white/80' }}">Low-stock report</a>
                    <a href="{{ route('users.index') }}" class="block px-3 py-2 rounded hover:bg-white/10 {{ request()->routeIs('users.*') ? 'bg-white/10 text-brass' : 'text-white/80' }}">Manage users</a>
                @endif
            </nav>
            <div class="px-3 py-4 border-t border-white/10">
                <p class="px-3 text-xs text-white/50 truncate">{{ auth()->user()->name }}</p>
                <p class="px-3 text-xs text-white/40 truncate mb-2">{{ auth()->user()->email }}</p>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="w-full text-left px-3 py-2 rounded text-sm text-white/80 hover:bg-white/10">Log out</button>
                </form>
            </div>
        </aside>

        <main class="flex-1 min-w-0">
            <div class="max-w-5xl mx-auto px-8 py-8">
                @if(session('status'))
                    <div class="mb-6 rounded border border-moss/30 bg-moss/10 px-4 py-3 text-sm text-moss">
                        {{ session('status') }}
                    </div>
                @endif
                @if($errors->any())
                    <div class="mb-6 rounded border border-rust/30 bg-rust/10 px-4 py-3 text-sm text-rust">
                        <ul class="list-disc list-inside space-y-1">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </div>
        </main>
    </div>
@else
    {{ $slot ?? '' }}
    @yield('content')
@endauth
</body>
</html>
