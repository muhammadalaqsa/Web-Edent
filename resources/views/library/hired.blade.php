@extends('layouts.app')
@section('title', 'Editor yang pernah di-hire')

@section('content')
<h1 class="mb-6 text-2xl font-bold">Editor yang pernah di-hire</h1>

<div class="grid gap-4 sm:grid-cols-2">
    @forelse ($editors as $e)
        <div class="flex gap-4 rounded-2xl border border-zinc-800 bg-zinc-900 p-5">
            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-purple-600 font-semibold">{{ strtoupper(substr($e->name, 0, 1)) }}</div>
            <div class="min-w-0">
                <p class="font-semibold">{{ $e->name }}</p>
                <p class="text-sm text-zinc-400">
                    {{ $e->skill_level ?: 'Level belum diisi' }}@if ($e->experience_years), {{ $e->experience_years }} tahun @endif
                </p>
                <p class="mt-2 text-sm text-zinc-500">
                    {{ $e->jumlah }}x order, terakhir {{ \Carbon\Carbon::parse($e->terakhir)->diffForHumans() }}
                </p>
            </div>
        </div>
    @empty
        <p class="col-span-full py-16 text-center text-zinc-500">Kamu belum pernah meng-hire editor.</p>
    @endforelse
</div>
@endsection
