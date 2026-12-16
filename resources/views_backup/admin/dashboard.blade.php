<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Admin — Edent</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-950 text-white">
    <nav class="border-b border-slate-800">
        <div class="mx-auto flex max-w-6xl items-center justify-between px-6 py-5">
            <a href="{{ route('sample.index') }}" class="text-2xl font-black text-cyan-400">Edent<span class="text-white">.</span></a>
            <div class="flex items-center gap-4 text-sm">
                <span class="text-slate-400">Admin: {{ Auth::guard('admin')->user()->name }}</span>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button class="rounded-lg border border-slate-700 px-3 py-1.5 hover:bg-slate-800">Keluar</button>
                </form>
            </div>
        </div>
    </nav>

    <main class="mx-auto max-w-6xl px-6 py-10">
        <h1 class="mb-8 text-3xl font-bold">Laporan Admin</h1>

        <div class="mb-10 grid grid-cols-2 gap-4 md:grid-cols-4">
            @foreach($stats as $label => $value)
                <div class="rounded-xl border border-slate-800 bg-slate-900 p-5">
                    <p class="text-sm text-slate-400">{{ $label }}</p>
                    <p class="mt-2 text-2xl font-bold text-cyan-400">{{ $value }}</p>
                </div>
            @endforeach
        </div>

        <div class="grid gap-6 lg:grid-cols-2">
            <section class="rounded-xl border border-slate-800 bg-slate-900 p-5">
                <h2 class="mb-4 text-lg font-bold">Order per status</h2>
                <table class="w-full text-sm">
                    <thead class="text-left text-slate-400"><tr><th class="pb-2">Status</th><th class="pb-2">Jumlah</th><th class="pb-2">Pendapatan</th></tr></thead>
                    <tbody>
                        @forelse($byStatus as $r)
                            <tr class="border-t border-slate-800"><td class="py-2">{{ $r->status }}</td><td>{{ $r->total }}</td><td>Rp {{ number_format($r->revenue, 0, ',', '.') }}</td></tr>
                        @empty
                            <tr><td colspan="3" class="py-4 text-center text-slate-500">Belum ada data.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </section>

            <section class="rounded-xl border border-slate-800 bg-slate-900 p-5">
                <h2 class="mb-4 text-lg font-bold">Layanan terlaris</h2>
                <table class="w-full text-sm">
                    <thead class="text-left text-slate-400"><tr><th class="pb-2">Layanan</th><th class="pb-2">Order</th><th class="pb-2">Pendapatan</th></tr></thead>
                    <tbody>
                        @forelse($topServices as $r)
                            <tr class="border-t border-slate-800"><td class="py-2">{{ $r->title }}</td><td>{{ $r->total }}</td><td>Rp {{ number_format($r->revenue, 0, ',', '.') }}</td></tr>
                        @empty
                            <tr><td colspan="3" class="py-4 text-center text-slate-500">Belum ada data.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </section>

            <section class="rounded-xl border border-slate-800 bg-slate-900 p-5 lg:col-span-2">
                <h2 class="mb-4 text-lg font-bold">Editor teratas</h2>
                <table class="w-full text-sm">
                    <thead class="text-left text-slate-400"><tr><th class="pb-2">Editor</th><th class="pb-2">Order</th><th class="pb-2">Rating</th></tr></thead>
                    <tbody>
                        @forelse($topEditors as $r)
                            <tr class="border-t border-slate-800"><td class="py-2">{{ $r->name }}</td><td>{{ $r->total_order }}</td><td>{{ $r->avg_rating ?? '-' }}</td></tr>
                        @empty
                            <tr><td colspan="3" class="py-4 text-center text-slate-500">Belum ada data.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </section>
        </div>
    </main>
</body>
</html>