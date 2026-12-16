@extends('layouts.app')
@section('title', $editor->name)
@section('content')
<a href="{{ route('home') }}" class="text-sm text-indigo-600">&larr; Kembali</a>
<h1 class="text-2xl font-bold mt-2">{{ $editor->name }}</h1>
<p class="text-slate-600 mb-6">{{ $editor->bio }}</p>

<h2 class="font-semibold mb-3">Sample Karya</h2>
<div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4 mb-8">
    @forelse ($samples as $s)
        <div class="bg-white rounded-lg shadow overflow-hidden">
            @include('editors._player', ['sample' => $s])
            <div class="p-3 text-sm font-medium">{{ $s->title }}</div>
        </div>
    @empty
        <p class="text-slate-500">Belum ada sample.</p>
    @endforelse
</div>

<h2 class="font-semibold mb-3">Layanan</h2>
<div class="space-y-3">
    @forelse ($services as $svc)
        <div class="bg-white rounded-lg shadow p-4 flex flex-wrap items-center justify-between gap-3">
            <div>
                <div class="font-medium">{{ $svc->title }}</div>
                <div class="text-sm text-slate-500">{{ $svc->description }}</div>
                <div class="text-xs text-slate-400 mt-1">Estimasi {{ $svc->delivery_days }} hari</div>
            </div>
            <div class="text-right">
                <div class="font-semibold">Rp {{ number_format($svc->price, 0, ',', '.') }}</div>
                {{-- Guest -> diarahkan ke halaman daftar client; Editor/Admin tidak bisa memesan --}}
                @if (! auth()->check() || auth()->user()->isClient())
                    <a href="{{ route('orders.create', $svc) }}" class="inline-block mt-2 bg-indigo-600 text-white text-sm rounded px-4 py-2">Pesan</a>
                @endif
            </div>
        </div>
    @empty
        <p class="text-slate-500">Belum ada layanan aktif.</p>
    @endforelse
</div>
@endsection
