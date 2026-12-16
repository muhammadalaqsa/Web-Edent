@extends('layouts.app')
@section('title', 'Info akun')

@section('content')
@php
    $rows = ['Peran' => ucfirst($guard), 'Bergabung' => $user->created_at?->translatedFormat('d F Y')];
    if ($guard === 'editor') {
        $rows += [
            'Level keahlian' => $user->skill_level,
            'Pengalaman'     => $user->experience_years ? $user->experience_years . ' tahun' : null,
            'Terverifikasi'  => $user->is_verified ? 'Ya' : 'Belum',
            'Bio'            => $user->bio,
        ];
    } else {
        $rows += ['Rentang budget' => $user->budget_range, 'Bio' => $user->bio];
    }
@endphp

<h1 class="mb-6 text-2xl font-bold">Info akun</h1>
<div class="max-w-xl rounded-2xl border border-zinc-800 bg-zinc-900 p-6">
    <div class="mb-6 flex items-center gap-4">
        <div class="flex h-16 w-16 items-center justify-center rounded-full bg-purple-600 text-2xl font-semibold">{{ strtoupper(substr($user->name, 0, 1)) }}</div>
        <div>
            <p class="text-lg font-semibold">{{ $user->name }}</p>
            <p class="text-sm text-zinc-400">{{ $user->email }}</p>
        </div>
    </div>
    <dl class="divide-y divide-zinc-800 text-sm">
        @foreach ($rows as $k => $v)
            <div class="flex justify-between gap-6 py-3">
                <dt class="text-zinc-400">{{ $k }}</dt>
                <dd class="text-right">{{ $v ?: '-' }}</dd>
            </div>
        @endforeach
    </dl>
</div>
@endsection
