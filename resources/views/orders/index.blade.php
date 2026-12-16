@extends('layouts.app')
@section('title', 'Riwayat Pesanan')
@section('content')
<h1 class="text-2xl font-bold mb-4">{{ auth()->user()->isEditor() ? 'Pesanan Masuk' : (auth()->user()->isAdmin() ? 'Semua Pesanan' : 'Riwayat Pesanan') }}</h1>
<div class="bg-white rounded-lg shadow overflow-x-auto">
<table class="w-full text-sm">
    <thead class="bg-slate-100 text-left"><tr>
        <th class="p-3">Kode</th><th class="p-3">Layanan</th><th class="p-3">Client</th><th class="p-3">Editor</th>
        <th class="p-3">Harga</th><th class="p-3">Pembayaran</th><th class="p-3">Status</th><th class="p-3">Tanggal</th><th></th>
    </tr></thead>
    <tbody>
    @forelse ($orders as $o)
        @php $pay = $o->payments->sortByDesc('id')->first(); @endphp
        <tr class="border-t">
            <td class="p-3 font-mono">{{ $o->code }}</td>
            <td class="p-3">{{ $o->service->title }}</td>
            <td class="p-3">{{ $o->client->name }}</td>
            <td class="p-3">{{ $o->editor->name }}</td>
            <td class="p-3">Rp {{ number_format($o->price, 0, ',', '.') }}</td>
            <td class="p-3">{{ $pay ? strtoupper($pay->method) . ' · ' . $pay->status : '-' }}</td>
            <td class="p-3"><span class="rounded bg-slate-100 px-2 py-1">{{ $o->statusLabel() }}</span></td>
            <td class="p-3">{{ $o->created_at->format('d M Y') }}</td>
            <td class="p-3"><a class="text-indigo-600" href="{{ route('orders.show', $o) }}">Detail</a></td>
        </tr>
    @empty
        <tr><td colspan="9" class="p-6 text-center text-slate-500">Belum ada pesanan.</td></tr>
    @endforelse
    </tbody>
</table>
</div>
<div class="mt-4">{{ $orders->links() }}</div>
@endsection
