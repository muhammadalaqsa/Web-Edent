@extends('layouts.app')
@section('title', 'Dashboard Admin')
@section('content')
<h1 class="text-2xl font-bold mb-4">Dashboard Admin</h1>

<div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <div class="bg-white rounded-lg shadow p-4"><div class="text-sm text-slate-500">Pengunjung hari ini</div><div class="text-xl font-bold">{{ $visitors['today'] }}</div></div>
    <div class="bg-white rounded-lg shadow p-4"><div class="text-sm text-slate-500">Pengunjung 30 hari</div><div class="text-xl font-bold">{{ $visitors['last30'] }}</div></div>
    <div class="bg-white rounded-lg shadow p-4"><div class="text-sm text-slate-500">Client yang memesan</div><div class="text-xl font-bold">{{ $orderStats['ordering'] }}</div></div>
    <div class="bg-white rounded-lg shadow p-4"><div class="text-sm text-slate-500">Total pembayaran masuk</div><div class="text-xl font-bold">Rp {{ number_format($orderStats['revenue'], 0, ',', '.') }}</div></div>
</div>

<div class="grid lg:grid-cols-2 gap-6 mb-6">
    <div class="bg-white rounded-lg shadow p-4">
        <h2 class="font-semibold mb-2">Pengunjung per Bulan</h2>
        <p class="text-xs text-slate-400 mb-2">Dihitung pengunjung unik per hari. Total pengunjung unik: {{ $visitors['unique'] }}.</p>
        <table class="w-full text-sm">
            @forelse ($visitsMonthly as $m => $c)
                <tr class="border-t"><td class="py-1">{{ \Carbon\Carbon::createFromFormat('Y-m', $m)->translatedFormat('F Y') }}</td><td class="text-right">{{ $c }}</td></tr>
            @empty
                <tr><td class="text-slate-500">Belum ada data.</td></tr>
            @endforelse
        </table>
    </div>
    <div class="bg-white rounded-lg shadow p-4">
        <h2 class="font-semibold mb-2">Pesanan ({{ $orderStats['total'] }})</h2>
        <table class="w-full text-sm">
            @foreach (\App\Models\Order::STATUS as $key => $label)
                <tr class="border-t"><td class="py-1">{{ $label }}</td><td class="text-right">{{ $orderStats['byStatus'][$key] ?? 0 }}</td></tr>
            @endforeach
        </table>
    </div>
</div>

<div class="bg-white rounded-lg shadow p-4 mb-6">
    <div class="flex justify-between items-center mb-2">
        <h2 class="font-semibold">Editor: Pemasukan & Jumlah Client</h2>
        <div class="text-sm space-x-2">
            <a href="?sort=desc" class="px-2 py-1 rounded {{ $dir === 'desc' ? 'bg-indigo-600 text-white' : 'bg-slate-100' }}">Client terbanyak</a>
            <a href="?sort=asc" class="px-2 py-1 rounded {{ $dir === 'asc' ? 'bg-indigo-600 text-white' : 'bg-slate-100' }}">Client tersedikit</a>
            <a href="{{ route('admin.report.pdf', ['sort' => $dir]) }}" class="px-2 py-1 rounded bg-green-600 text-white">Download PDF</a>
        </div>
    </div>
    <table class="w-full text-sm">
        <thead class="text-left bg-slate-100"><tr><th class="p-2">#</th><th class="p-2">Editor</th><th class="p-2">Jumlah client</th><th class="p-2">Pemasukan</th></tr></thead>
        <tbody>
        @forelse ($editors as $i => $e)
            <tr class="border-t"><td class="p-2">{{ $i + 1 }}</td><td class="p-2">{{ $e->name }}</td><td class="p-2">{{ $e->clients_count }}</td><td class="p-2">Rp {{ number_format($e->income ?? 0, 0, ',', '.') }}</td></tr>
        @empty
            <tr><td colspan="4" class="p-4 text-center text-slate-500">Belum ada editor.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>

<div class="bg-white rounded-lg shadow p-4">
    <h2 class="font-semibold mb-2">Pesanan Terbaru</h2>
    <table class="w-full text-sm">
        @foreach ($recentOrders as $o)
            <tr class="border-t">
                <td class="p-2 font-mono"><a class="text-indigo-600" href="{{ route('orders.show', $o) }}">{{ $o->code }}</a></td>
                <td class="p-2">{{ $o->client->name }} → {{ $o->editor->name }}</td>
                <td class="p-2">Rp {{ number_format($o->price, 0, ',', '.') }}</td>
                <td class="p-2">{{ $o->statusLabel() }}</td>
            </tr>
        @endforeach
    </table>
</div>
@endsection
