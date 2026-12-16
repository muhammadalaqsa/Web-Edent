<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Edent - Sample Video Editor')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-zinc-950 text-zinc-100">

    @php
        $who = collect(['editor', 'client', 'admin'])->first(fn ($g) => Auth::guard($g)->check());
    @endphp

    <nav class="sticky top-0 z-40 h-16 border-b border-zinc-800 bg-zinc-950/90 backdrop-blur">
        <div class="mx-auto flex h-full max-w-7xl items-center justify-between gap-4 px-4">
            <a href="{{ route('sample.index') }}" class="text-2xl font-bold text-purple-400">edent.</a>

            <div class="flex items-center gap-3">
                @if ($who)
                    <span class="hidden text-sm text-zinc-400 sm:inline">
                        {{ ucfirst($who) }}: {{ Auth::guard($who)->user()->name }}
                    </span>

                    @if ($who === 'admin')
                        <a href="{{ route('admin.dashboard') }}" class="text-sm text-purple-400 hover:underline">Laporan</a>
                    @endif

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit"
                                class="rounded-full border border-zinc-700 px-4 py-2 text-sm hover:bg-zinc-800">
                            Keluar
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}"
                       class="rounded-full bg-purple-600 px-4 py-2 text-sm font-semibold text-white hover:bg-purple-500">
                        Masuk
                    </a>
                @endif
            </div>
        </div>
    </nav>

    <main class="mx-auto @yield('width', 'max-w-3xl') px-6 py-10">
        @yield('content')
    </main>

</body>
</html>