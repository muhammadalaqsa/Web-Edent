@extends('layouts.app')
@section('title', $editor->name)

@section('content')
@php $isMe = (int) auth('editor')->id() === (int) $editor->editor_id; @endphp

{{-- Banner --}}
<div class="h-32 rounded-2xl bg-gradient-to-r from-purple-900 via-purple-700 to-fuchsia-700 sm:h-44"></div>

{{-- Header channel --}}
<div class="-mt-10 flex flex-col gap-4 px-2 sm:flex-row sm:items-end sm:px-6">
    <div class="flex h-24 w-24 shrink-0 items-center justify-center rounded-full bg-purple-600 text-4xl font-bold ring-4 ring-zinc-950 sm:h-32 sm:w-32">
        {{ strtoupper(substr($editor->name, 0, 1)) }}
    </div>

    <div class="min-w-0 flex-1">
        <h1 class="flex flex-wrap items-center gap-2 text-2xl font-bold">
            {{ $editor->name }}
            @if ($editor->is_verified)
                <span class="rounded-full bg-purple-950 px-2 py-0.5 text-xs font-medium text-purple-300">Terverifikasi</span>
            @endif
        </h1>
        <p class="mt-1 text-sm text-zinc-400">
            {{ $editor->skill_level ?: 'Editor' }}
            @if ($editor->experience_years) · {{ $editor->experience_years }} tahun pengalaman @endif
            · {{ $videos->count() }} video
        </p>
        @if ($editor->bio)
            <p class="mt-2 line-clamp-2 max-w-2xl text-sm text-zinc-400">{{ $editor->bio }}</p>
        @endif
    </div>

    @if ($isMe)
        <a href="{{ route('my.videos') }}" class="rounded-full border border-zinc-700 px-4 py-2 text-sm hover:bg-zinc-800">Kelola video</a>
    @endif

    @auth('client')
        <form method="POST" action="{{ route('chat.start', $editor->editor_id) }}">
            @csrf
            <button class="rounded-full bg-purple-600 px-5 py-2 text-sm font-semibold hover:bg-purple-500">Kirim pesan</button>
        </form>
    @endauth
</div>

{{-- Tab --}}
<div class="mt-8 flex gap-6 border-b border-zinc-800 text-sm">
    @foreach (['video' => 'Video', 'layanan' => 'Layanan', 'tentang' => 'Tentang'] as $key => $label)
        <button type="button" data-tab="{{ $key }}"
                class="tab-btn -mb-px border-b-2 border-transparent px-1 pb-3 font-medium text-zinc-400 hover:text-white">
            {{ $label }}
        </button>
    @endforeach
</div>

{{-- Video --}}
<section id="tab-video" class="tab-panel mt-6">
    <div class="grid gap-x-4 gap-y-8 sm:grid-cols-2 lg:grid-cols-3">
        @forelse ($videos as $v)
            <a href="{{ route('sample.show', $v->id) }}" class="group block">
                <div class="aspect-video overflow-hidden rounded-xl bg-purple-950">
                    @if ($v->thumbnail_path)
                        <img src="{{ asset('storage/' . $v->thumbnail_path) }}" alt="{{ $v->title }}" class="h-full w-full object-cover">
                    @else
                        <div class="flex h-full items-center justify-center text-sm text-purple-300">Belum ada thumbnail</div>
                    @endif
                </div>
                <p class="mt-3 line-clamp-2 font-semibold group-hover:text-purple-300">{{ $v->title }}</p>
                <p class="mt-1 text-xs text-zinc-500">{{ $v->created_at?->diffForHumans() }}</p>
            </a>
        @empty
            <p class="col-span-full py-16 text-center text-zinc-500">Editor ini belum mengunggah video.</p>
        @endforelse
    </div>
</section>

{{-- Layanan --}}
<section id="tab-layanan" class="tab-panel mt-6 hidden">
    <div class="grid gap-4 sm:grid-cols-2">
        @forelse ($services as $s)
            <div class="rounded-2xl border border-zinc-800 bg-zinc-900 p-5">
                <div class="flex items-start justify-between gap-3">
                    <h3 class="font-semibold">{{ $s->title }}</h3>
                    @if ($s->category)
                        <span class="shrink-0 rounded-full bg-zinc-800 px-2 py-0.5 text-xs text-zinc-300">{{ $s->category }}</span>
                    @endif
                </div>
                @if ($s->description)
                    <p class="mt-2 text-sm text-zinc-400">{{ $s->description }}</p>
                @endif
                <div class="mt-4 flex items-end justify-between">
                    <p class="text-lg font-bold text-purple-400">Rp {{ number_format($s->price, 0, ',', '.') }}</p>
                    @if ($s->duration)<p class="text-xs text-zinc-500">Durasi: {{ $s->duration }}</p>@endif
                </div>
            </div>
        @empty
            <p class="col-span-full py-16 text-center text-zinc-500">Belum ada layanan yang ditawarkan.</p>
        @endforelse
    </div>
</section>

{{-- Tentang --}}
<section id="tab-tentang" class="tab-panel mt-6 hidden">
    <div class="max-w-xl rounded-2xl border border-zinc-800 bg-zinc-900 p-6">
        @php
            $rows = [
                'Level keahlian' => $editor->skill_level,
                'Pengalaman'     => $editor->experience_years ? $editor->experience_years . ' tahun' : null,
                'Bergabung'      => $editor->created_at?->translatedFormat('d F Y'),
            ];
        @endphp
        @if ($editor->bio)<p class="mb-4 text-sm text-zinc-300">{{ $editor->bio }}</p>@endif
        @if ($editor->portfolio_desc)<p class="mb-4 text-sm text-zinc-400">{{ $editor->portfolio_desc }}</p>@endif
        <dl class="divide-y divide-zinc-800 text-sm">
            @foreach ($rows as $k => $val)
                <div class="flex justify-between gap-6 py-3">
                    <dt class="text-zinc-400">{{ $k }}</dt>
                    <dd>{{ $val ?: '-' }}</dd>
                </div>
            @endforeach
        </dl>
    </div>
</section>

<script>
    const tabs = document.querySelectorAll('.tab-btn');
    function showTab(name) {
        document.querySelectorAll('.tab-panel').forEach(p => p.classList.toggle('hidden', p.id !== 'tab-' + name));
        tabs.forEach(b => {
            const on = b.dataset.tab === name;
            b.classList.toggle('border-purple-500', on);
            b.classList.toggle('text-white', on);
            b.classList.toggle('border-transparent', !on);
            b.classList.toggle('text-zinc-400', !on);
        });
    }
    tabs.forEach(b => b.addEventListener('click', () => showTab(b.dataset.tab)));
    showTab('video');
</script>
@endsection
