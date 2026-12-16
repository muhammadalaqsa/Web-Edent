@extends('layouts.app')
@section('title', 'Masuk')
@section('content')
<div class="max-w-md mx-auto bg-white rounded-lg shadow p-6">
    <h1 class="text-xl font-bold mb-4">Masuk</h1>
    <form method="POST" action="{{ route('login') }}" class="space-y-3">@csrf
        <input name="email" type="email" value="{{ old('email') }}" placeholder="Email" class="w-full border rounded px-3 py-2" required>
        <input name="password" type="password" placeholder="Password" class="w-full border rounded px-3 py-2" required>
        <label class="text-sm flex items-center gap-2"><input type="checkbox" name="remember"> Ingat saya</label>
        <button class="w-full bg-indigo-600 text-white rounded py-2">Masuk</button>
    </form>
    <p class="text-sm mt-4">Belum punya akun? <a class="text-indigo-600 underline" href="{{ route('register') }}">Daftar sebagai client</a></p>
</div>
@endsection
