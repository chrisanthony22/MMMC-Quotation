<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Drydock PM' }} · Drydock PM</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = { theme: { extend: {
            fontFamily: { sans: ['Inter', 'system-ui', 'sans-serif'] },
            colors: { hull: { 900: '#0f2a3d', 800: '#16384f', 700: '#1d4a67', 100: '#e6eef3', 50: '#f3f7f9' } }
        } } }
    </script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>dialog::backdrop { background: rgba(15, 42, 61, .45); } dialog { max-height: 90vh; }</style>
</head>
<body class="bg-hull-50 text-slate-800 font-sans antialiased">
<header class="bg-hull-900 text-white">
    <div class="max-w-[1500px] mx-auto px-4 h-14 flex items-center justify-between gap-4">
        <div class="flex items-center gap-8">
            <a href="{{ route('projects.index') }}" class="font-semibold tracking-tight">Drydock PM</a>
            <nav class="flex gap-1 text-sm">
                @php
                    $nav = [
                        'projects.index' => ['Projects', 'projects*'],
                        'customers.index' => ['Customers', 'customers*'],
                        'services.index' => ['Services & rates', 'services*'],
                        'categories.index' => ['Categories', 'categories*'],
                        'items.index' => ['Items', 'items*'],
                        'uoms.index' => ['UOM', 'uoms*'],
                        'users.index' => ['Users', 'users*'],
                    ];
                @endphp
                @foreach ($nav as $route => [$label, $pattern])
                    <a href="{{ route($route) }}"
                       class="px-3 py-2 rounded-md {{ request()->is($pattern) ? 'bg-white/15' : 'hover:bg-white/10' }}">{{ $label }}</a>
                @endforeach
            </nav>
        </div>

        @auth
        <div class="flex items-center gap-4 text-sm">
            <span class="text-slate-300">{{ auth()->user()->name }}</span>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="px-3 py-1.5 rounded-md bg-white/10 hover:bg-white/20 text-xs font-medium">Logout</button>
            </form>
        </div>
        @endauth
    </div>
</header>

<main class="max-w-[1500px] mx-auto px-4 py-6">
    @if (session('status'))
        <div class="mb-4 rounded-md bg-emerald-50 border border-emerald-200 text-emerald-900 text-sm px-4 py-2">{{ session('status') }}</div>
    @endif
    @if ($errors->any())
        <div class="mb-4 rounded-md bg-red-50 border border-red-200 text-red-900 text-sm px-4 py-2">
            <ul class="list-disc pl-5">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
        </div>
    @endif
    @yield('content')
</main>
@stack('scripts')
</body>
</html>