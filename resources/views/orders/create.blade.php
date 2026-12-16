@extends('layouts.app')
@section('title', 'Buat Pesanan')
@section('content')
<div class="max-w-xl mx-auto bg-white rounded-lg shadow p-6">
    <h1 class="text-xl font-bold mb-1">Konfirmasi Pesanan</h1>
    <p class="text-sm text-slate-500 mb-4">{{ $service->title }} oleh {{ $service->editor->name }} · Rp {{ number_format($service->price, 0, ',', '.') }}</p>
    <form method="POST" action="{{ route('orders.store', $service) }}" class="space-y-3">@csrf
        <label class="text-sm font-medium">Brief / kebutuhan edit</label>
        <textarea name="brief" rows="6" class="w-full border rounded px-3 py-2" placeholder="Jelaskan gaya, durasi, referensi, link bahan mentah (Drive/Dropbox), dll." required>{{ old('brief') }}</textarea>
        <button class="bg-indigo-600 text-white rounded px-5 py-2">Buat Pesanan</button>
    </form>
</div>
@endsection
