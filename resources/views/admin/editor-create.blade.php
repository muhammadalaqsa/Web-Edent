@extends('layouts.app')
@section('title', 'Tambah Editor')
@section('content')
<div class="max-w-md mx-auto bg-white rounded-lg shadow p-6">
    <h1 class="text-xl font-bold mb-4">Tambah Akun Editor</h1>
    <form method="POST" action="{{ route('admin.editors.store') }}" class="space-y-3">@csrf
        <input name="name" value="{{ old('name') }}" placeholder="Nama" class="w-full border rounded px-3 py-2" required>
        <input name="email" type="email" value="{{ old('email') }}" placeholder="Email" class="w-full border rounded px-3 py-2" required>
        <input name="password" type="password" placeholder="Password awal (min. 8)" class="w-full border rounded px-3 py-2" required>
        <textarea name="bio" rows="3" placeholder="Bio singkat" class="w-full border rounded px-3 py-2">{{ old('bio') }}</textarea>
        <button class="w-full bg-indigo-600 text-white rounded py-2">Simpan</button>
    </form>
</div>
@endsection
