@extends('layouts.app')
@section('title', $title)

@section('content')
<h1 class="mb-6 text-2xl font-bold">{{ $title }}</h1>

@forelse ($videos as $v)
    <div class="mb-5 flex gap-4">
        <a href="{{ route('sample.show', $v->id) }}" class="aspect-video w-44 shrink-0 overflow-hidden rounded-xl bg-purple-950 sm:w-60">
            @if ($v->thumbnail_path)
                <img src="{{ asset('storage/' . $v->thumbnail_path) }}" alt="{{ $v->title }}" class="h-full w-full object-cover">
            @endif
        </a>
        <div class="min-w-0 flex-1">
            <a href="{{ route('sample.show', $v->id) }}" class="line-clamp-2 font-semibold hover:text-purple-300">{{ $v->title }}</a>
            <p class="mt-1 text-sm text-zinc-400">{{ $v->editor->name ?? 'Editor tidak diketahui' }}</p>
            <p class="mt-1 line-clamp-2 text-sm text-zinc-500">{{ $v->description }}</p>

            <div class="mt-3 flex gap-2 text-sm">
                @if ($manage ?? false)
                    <a href="{{ route('sample.edit', $v->id) }}" class="rounded-full border border-zinc-700 px-3 py-1 hover:bg-zinc-800">Edit</a>
                    <form method="POST" action="{{ route('sample.destroy', $v->id) }}" onsubmit="return confirm('Hapus video ini?')">
                        @csrf @method('DELETE')
                        <button class="rounded-full border border-red-900 px-3 py-1 text-red-400 hover:bg-red-950">Hapus</button>
                    </form>
                @endif
                @if ($toggle ?? false)
                    <form method="POST" action="{{ route('watchlater.toggle', $v->id) }}">@csrf
                        <button class="rounded-full border border-zinc-700 px-3 py-1 hover:bg-zinc-800">Hapus dari daftar</button>
                    </form>
                @endif
            </div>
        </div>
    </div>
@empty
    <p class="py-16 text-center text-zinc-500">{{ $empty }}</p>
@endforelse
@endsection
