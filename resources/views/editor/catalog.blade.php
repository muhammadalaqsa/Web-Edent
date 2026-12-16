@extends('layouts.app')
@section('title', 'Layanan & Sample')
@section('content')
<div class="grid lg:grid-cols-2 gap-6">
<section>
    <h2 class="font-semibold mb-2">Layanan</h2>
    <form method="POST" action="{{ route('editor.services.store') }}" class="bg-white rounded-lg shadow p-4 space-y-2 mb-4">@csrf
        <input name="title" placeholder="Nama layanan" class="w-full border rounded px-3 py-2" required>
        <textarea name="description" rows="2" placeholder="Deskripsi" class="w-full border rounded px-3 py-2"></textarea>
        <div class="flex gap-2">
            <input name="price" type="number" min="10000" placeholder="Harga (Rp)" class="flex-1 border rounded px-3 py-2" required>
            <input name="delivery_days" type="number" min="1" value="3" class="w-28 border rounded px-3 py-2" required>
        </div>
        <button class="bg-indigo-600 text-white rounded px-4 py-2 text-sm">Tambah Layanan</button>
    </form>
    @foreach ($services as $s)
        <div class="bg-white rounded-lg shadow p-3 mb-2 flex justify-between items-center text-sm">
            <div>
                <div class="font-medium">{{ $s->title }} @unless($s->is_active)<span class="text-xs text-slate-400">(nonaktif)</span>@endunless</div>
                <div class="text-slate-500">Rp {{ number_format($s->price, 0, ',', '.') }} · {{ $s->delivery_days }} hari</div>
            </div>
            <form method="POST" action="{{ route('editor.services.toggle', $s) }}">@csrf @method('PATCH')
                <button class="text-indigo-600">{{ $s->is_active ? 'Nonaktifkan' : 'Aktifkan' }}</button>
            </form>
        </div>
    @endforeach
</section>

<section>
    <h2 class="font-semibold mb-2">Sample Video</h2>
    <form method="POST" action="{{ route('editor.samples.store') }}" class="bg-white rounded-lg shadow p-4 space-y-2 mb-4">@csrf
        <input name="title" placeholder="Judul sample" class="w-full border rounded px-3 py-2" required>
        <input name="video_url" type="url" placeholder="Link YouTube atau URL file .mp4" class="w-full border rounded px-3 py-2" required>
        <button class="bg-indigo-600 text-white rounded px-4 py-2 text-sm">Tambah Sample</button>
    </form>
    @foreach ($samples as $s)
        <div class="bg-white rounded-lg shadow overflow-hidden mb-3">
            @include('editors._player', ['sample' => $s])
            <div class="p-3 flex justify-between text-sm">
                <span class="font-medium">{{ $s->title }}</span>
                <form method="POST" action="{{ route('editor.samples.destroy', $s) }}">@csrf @method('DELETE')<button class="text-red-600">Hapus</button></form>
            </div>
        </div>
    @endforeach
</section>
</div>
@endsection
