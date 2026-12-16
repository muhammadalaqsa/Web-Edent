@extends('layouts.app')
@section('title', 'Dashboard Editor')
@section('content')
<div class="flex items-center justify-between mb-4">
    <h1 class="text-2xl font-bold">Pemasukan Saya</h1>
    <a href="{{ route('editor.report.pdf') }}" class="bg-indigo-600 text-white rounded px-4 py-2 text-sm">Download PDF</a>
</div>

<h2 class="font-semibold mb-2">Catatan Pemasukan per Bulan (12 bulan terakhir)</h2>
@php $max = max(1, $monthly->max('total') ?? 1); @endphp
<div class="bg-white rounded-lg shadow overflow-x-auto">
<table class="w-full text-sm">
    <thead class="bg-slate-100 text-left"><tr><th class="p-3">Bulan</th><th class="p-3">Transaksi</th><th class="p-3">Pemasukan</th><th class="p-3 w-1/3"></th></tr></thead>
    <tbody>
    @forelse ($monthly as $month => $row)
        <tr class="border-t">
            <td class="p-3">{{ \Carbon\Carbon::createFromFormat('Y-m', $month)->translatedFormat('F Y') }}</td>
            <td class="p-3">{{ $row['count'] }}</td>
            <td class="p-3">Rp {{ number_format($row['total'], 0, ',', '.') }}</td>
            <td class="p-3"><div class="h-2 bg-indigo-500 rounded" style="width: {{ round($row['total'] / $max * 100) }}%"></div></td>
        </tr>
    @empty
        <tr><td colspan="4" class="p-6 text-center text-slate-500">Belum ada pemasukan.</td></tr>
    @endforelse
    </tbody>
</table>
</div>
@endsection
