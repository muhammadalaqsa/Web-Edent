@extends('layouts.app')
@section('title', 'Temukan Editor')
@section('content')
<div class="flex flex-wrap items-center justify-between gap-3 mb-6">
    <h1 class="text-2xl font-bold">Temukan Editor Video</h1>
    <form method="GET" class="flex gap-2">
        <input name="q" value="{{ request('q') }}" placeholder="Cari nama editor..." class="border rounded px-3 py-2 text-sm">
        <button class="bg-slate-800 text-white rounded px-4 text-sm">Cari</button>
    </form>
</div>

@if ($featured->isNotEmpty() && ! request('q'))
<h2 class="font-semibold mb-3">Sample Terbaru</h2>
<div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4 mb-8">
    @foreach ($featured as $s)
        <div class="bg-white rounded-lg shadow overflow-hidden">
            @include('editors._player', ['sample' => $s])
            <div class="p-3 text-sm">
                <div class="font-medium">{{ $s->title }}</div>
                <a class="text-indigo-600" href="{{ route('editors.show', $s->editor_id) }}">oleh {{ $s->editor->name }}</a>
            </div>
        </div>
    @endforeach
</div>
@endif

<h2 class="font-semibold mb-3">Daftar Editor</h2>
<div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
    @forelse ($editors as $e)
        <a href="{{ route('editors.show', $e) }}" class="bg-white rounded-lg shadow p-4 hover:shadow-md transition">
            <div class="font-semibold">{{ $e->name }}</div>
            <p class="text-sm text-slate-500 line-clamp-2">{{ $e->bio ?: 'Editor video profesional.' }}</p>
            <div class="mt-3 text-sm flex justify-between">
                <span>{{ $e->samples_count }} sample</span>
                <span class="font-medium">{{ $e->min_price ? 'mulai Rp ' . number_format($e->min_price, 0, ',', '.') : '-' }}</span>
            </div>
        </a>
    @empty
        <p class="text-slate-500">Belum ada editor.</p>
    @endforelse
</div>
<div class="mt-6">{{ $editors->links() }}</div>
@endsection
