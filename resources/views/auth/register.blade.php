@extends('layouts.app')
@section('title', 'Daftar')
@section('content')
@php $role = old('role', request('role', 'client')); @endphp
<div class="max-w-md mx-auto bg-white rounded-lg shadow p-6" x-data>
    <h1 class="text-xl font-bold mb-1">Buat Akun</h1>
    <p class="text-sm text-slate-500 mb-4">Client untuk memesan jasa edit, editor untuk menawarkan jasa.</p>

    <form method="POST" action="{{ route('register') }}" class="space-y-3">@csrf
        <div class="grid grid-cols-2 gap-2">
            <label class="border rounded p-3 cursor-pointer text-center text-sm">
                <input type="radio" name="role" value="client" {{ $role === 'client' ? 'checked' : '' }}
                       onchange="document.getElementById('bio-box').classList.add('hidden')"> Client
            </label>
            <label class="border rounded p-3 cursor-pointer text-center text-sm">
                <input type="radio" name="role" value="editor" {{ $role === 'editor' ? 'checked' : '' }}
                       onchange="document.getElementById('bio-box').classList.remove('hidden')"> Editor
            </label>
        </div>

        <input name="name" value="{{ old('name') }}" placeholder="Nama lengkap" class="w-full border rounded px-3 py-2" required>
        <input name="email" type="email" value="{{ old('email') }}" placeholder="Email" class="w-full border rounded px-3 py-2" required>
        <input name="password" type="password" placeholder="Password (min. 8 karakter)" class="w-full border rounded px-3 py-2" required>
        <input name="password_confirmation" type="password" placeholder="Ulangi password" class="w-full border rounded px-3 py-2" required>

        <div id="bio-box" class="{{ $role === 'editor' ? '' : 'hidden' }}">
            <textarea name="bio" rows="3" placeholder="Bio singkat (keahlian, pengalaman)" class="w-full border rounded px-3 py-2">{{ old('bio') }}</textarea>
        </div>

        <button class="w-full bg-indigo-600 text-white rounded py-2">Daftar</button>
    </form>
    <p class="text-sm mt-4">Sudah punya akun? <a class="text-indigo-600 underline" href="{{ route('login') }}">Masuk</a></p>
</div>
@endsection