@extends('samples.layout')
@section('title', $sample->title . ' — Edent')

@section('content')
    <a href="{{ route('sample.index') }}" class="mb-6 inline-block text-sm text-cyan-400 hover:underline">← Kembali</a>

    <video controls class="mb-6 w-full rounded-xl border border-slate-800 bg-black"
           @if($sample->thumbnail_path) poster="{{ asset('storage/' . $sample->thumbnail_path) }}" @endif>
        <source src="{{ asset('storage/' . $sample->video_path) }}">
        Browser kamu tidak mendukung pemutar video.
    </video>

    <h1 class="mb-2 text-3xl font-bold">{{ $sample->title }}</h1>
    <p class="mb-6 text-sm text-slate-500">Editor: {{ $sample->editor->name ?? 'Tidak diketahui' }}</p>
    <p class="leading-relaxed text-slate-300">{{ $sample->description ?: 'Belum ada deskripsi.' }}</p>
@endsection