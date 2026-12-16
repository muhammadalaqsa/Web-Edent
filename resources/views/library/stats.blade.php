@extends('layouts.app')
@section('title', 'Statistik pemasukan')

@section('content')
<div class="rounded-2xl border border-zinc-800 bg-zinc-900 p-6">
    <div class="flex items-start justify-between gap-4">
        <div>
            <h1 class="text-xl font-bold">Statistik pemasukan</h1>
            <p id="note" class="mt-1 text-sm text-zinc-400"></p>
        </div>

        <div class="relative">
            <button id="period-btn" type="button" class="flex items-center gap-2 rounded-lg border border-zinc-700 px-3 py-2 text-sm hover:bg-zinc-800">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
                <span id="period-label">Mingguan</span>
            </button>
            <ul id="period-menu" class="absolute right-0 z-10 mt-2 hidden w-40 rounded-lg border border-zinc-700 bg-zinc-900 py-1 text-sm shadow-xl">
                <li><button data-p="minggu" class="w-full px-4 py-2 text-left hover:bg-zinc-800">Mingguan</button></li>
                <li><button data-p="bulan"  class="w-full px-4 py-2 text-left hover:bg-zinc-800">Bulanan</button></li>
                <li><button data-p="tahun"  class="w-full px-4 py-2 text-left hover:bg-zinc-800">Tahunan</button></li>
            </ul>
        </div>
    </div>

    <div class="mt-6 grid gap-3 sm:grid-cols-3">
        <div class="rounded-xl border border-zinc-800 p-4"><p class="text-sm text-zinc-400">Total pemasukan</p><p id="sum-total" class="mt-1 text-2xl font-bold text-purple-400"></p></div>
        <div class="rounded-xl border border-zinc-800 p-4"><p class="text-sm text-zinc-400">Jumlah order</p><p id="sum-count" class="mt-1 text-2xl font-bold text-purple-400"></p></div>
        <div class="rounded-xl border border-zinc-800 p-4"><p class="text-sm text-zinc-400">Rata-rata per periode</p><p id="sum-avg" class="mt-1 text-2xl font-bold text-purple-400"></p></div>
    </div>

    <div id="bars" class="mt-8 flex items-end gap-2"></div>

    <div class="mt-8 overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="text-left text-zinc-400"><tr><th class="py-2">Periode</th><th class="py-2">Order</th><th class="py-2 text-right">Pemasukan</th></tr></thead>
            <tbody id="rows" class="divide-y divide-zinc-800"></tbody>
        </table>
    </div>
</div>

<script>
    const data = @json($series);
    const names = { minggu: 'Mingguan', bulan: 'Bulanan', tahun: 'Tahunan' };
    const notes = {
        minggu: '8 minggu terakhir (tanggal = awal minggu)',
        bulan:  '12 bulan terakhir',
        tahun:  '5 tahun terakhir',
    };
    const rp = n => 'Rp ' + Math.round(n).toLocaleString('id-ID');
    const $ = id => document.getElementById(id);

    function render(p) {
        const rows = data[p];
        const total = rows.reduce((a, r) => a + r.total, 0);
        const count = rows.reduce((a, r) => a + r.count, 0);
        const max = Math.max(...rows.map(r => r.total), 1);

        $('period-label').textContent = names[p];
        $('note').textContent = notes[p];
        $('sum-total').textContent = rp(total);
        $('sum-count').textContent = count;
        $('sum-avg').textContent = rp(total / rows.length);

        $('bars').innerHTML = rows.map(r => `
            <div class="flex flex-1 flex-col items-center gap-1" title="${r.label}: ${rp(r.total)}">
                <div class="flex h-40 w-full items-end">
                    <div class="w-full rounded-t bg-purple-500" style="height:${r.total ? Math.max(r.total / max * 100, 3) : 0}%"></div>
                </div>
                <span class="text-xs text-zinc-500">${r.label}</span>
            </div>`).join('');

        $('rows').innerHTML = rows.slice().reverse().map(r => `
            <tr><td class="py-2">${r.label}</td><td class="py-2">${r.count}</td><td class="py-2 text-right">${rp(r.total)}</td></tr>`).join('');
    }

    $('period-btn').addEventListener('click', e => { e.stopPropagation(); $('period-menu').classList.toggle('hidden'); });
    document.addEventListener('click', () => $('period-menu').classList.add('hidden'));
    document.querySelectorAll('#period-menu button').forEach(b =>
        b.addEventListener('click', () => render(b.dataset.p)));

    render('minggu');
</script>
@endsection
