@extends('layouts.app')
@section('title', 'Simulasi Pembayaran')
@section('content')
<div class="max-w-md mx-auto bg-white rounded-lg shadow p-6 text-center">
    <div class="text-xs uppercase tracking-wide text-amber-600 mb-2">Mode simulasi (PAYMENT_DRIVER=fake)</div>
    <h1 class="text-xl font-bold mb-1">Bayar dengan {{ strtoupper($payment->method) }}</h1>
    <p class="mb-4">Rp {{ number_format($payment->amount, 0, ',', '.') }}</p>
    <form method="POST" action="{{ route('payments.fake.pay', $payment) }}">@csrf
        <button class="w-full bg-green-600 text-white rounded py-2">Simulasikan Pembayaran Berhasil</button>
    </form>
</div>
@endsection
