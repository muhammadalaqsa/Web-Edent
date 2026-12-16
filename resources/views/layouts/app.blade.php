<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', config('app.name'))</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-800">
@php
    $u = auth()->user();
    $menu = match ($u?->role) {
        'admin'  => [['Dashboard', 'admin.dashboard'], ['Tambah Editor', 'admin.editors.create'], ['Semua Pesanan', 'orders.index'], ['Lihat Website', 'home']],
        'editor' => [['Dashboard & Pemasukan', 'editor.dashboard'], ['Layanan & Sample', 'editor.catalog'], ['Pesanan Masuk', 'orders.index'], ['Lihat Website', 'home']],
        'client' => [['Jelajahi Editor', 'home'], ['Riwayat Pesanan', 'orders.index']],
        default  => [],
    };
@endphp
<div class="min-h-screen md:flex">
    @auth
    <aside class="bg-slate-900 text-slate-200 md:w-60 md:min-h-screen p-4 shrink-0">
        <a href="{{ route('home') }}" class="block text-lg font-bold text-white mb-1">{{ config('app.name') }}</a>
        <p class="text-xs text-slate-400 mb-4">{{ $u->name }} · {{ ucfirst($u->role) }}</p>
        <nav class="space-y-1">
            @foreach ($menu as [$label, $route])
                <a href="{{ route($route) }}"
                   class="block rounded px-3 py-2 text-sm hover:bg-slate-700 {{ request()->routeIs($route) ? 'bg-slate-700 text-white' : '' }}">{{ $label }}</a>
            @endforeach
        </nav>
        <form method="POST" action="{{ route('logout') }}" class="mt-6">@csrf
            <button class="w-full text-left rounded px-3 py-2 text-sm text-red-300 hover:bg-slate-700">Keluar</button>
        </form>
    </aside>
    @endauth

    <div class="flex-1 min-w-0">
        @guest
        <header class="bg-white border-b">
            <div class="max-w-6xl mx-auto px-6 py-3 flex items-center justify-">
                <a href="{{ route('home') }}" class="font-bold text-lg">{{ config('app.name') }}</a>
                <div class="space-x-2 text-sm">
                    <a href="{{ route('login') }}" class="px-3 py-2 rounded hover:bg-slate-100">Masuk</a>
                    <a href="{{ route('register', ['role' => 'client']) }}" class="px-3 py-2 rounded hover:bg-slate-100">Daftar Client</a>
<a href="{{ route('register', ['role' => 'editor']) }}" class="px-3 py-2 rounded bg-indigo-600 text-white hover:bg-indigo-700">Daftar Editor</a>
            </div>
        </header>
        @endguest

        <main class="max-w-6xl mx-auto p-6">
            @if (session('ok'))
                <div class="mb-4 rounded bg-green-100 text-green-800 px-4 py-3 text-sm">{{ session('ok') }}</div>
            @endif
            @if ($errors->any())
                <div class="mb-4 rounded bg-red-100 text-red-800 px-4 py-3 text-sm">
                    @foreach ($errors->all() as $e)<div>{{ $e }}</div>@endforeach
                </div>
            @endif
            @yield('content')
        </main>
    </div>
</div>
@stack('scripts')
</body>
</html>
