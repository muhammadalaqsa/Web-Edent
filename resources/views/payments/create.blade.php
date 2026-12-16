@extends('layouts.app')
@section('title', 'Pembayaran')
@section('content')
<div class="max-w-md mx-auto bg-white rounded-lg shadow p-6">
    <h1 class="text-xl font-bold mb-1">Pembayaran</h1>
    <p class="text-sm text-slate-500 mb-4">{{ $order->code }} · Total <b>Rp {{ number_format($order->price, 0, ',', '.') }}</b></p>
    <form method="POST" action="{{ route('payments.store', $order) }}" class="space-y-3">@csrf
        <label class="flex items-center gap-3 border rounded p-3 cursor-pointer">
            <input type="radio" name="method" value="gopay" required> <span class="font-medium">GoPay</span>
        </label>
        <label class="flex items-center gap-3 border rounded p-3 cursor-pointer">
            <input type="radio" name="method" value="dana" required> <span class="font-medium">DANA</span>
        </label>
        <button class="w-full bg-indigo-600 text-white rounded py-2">Lanjutkan Pembayaran</button>
    </form>
</div>
@endsection
