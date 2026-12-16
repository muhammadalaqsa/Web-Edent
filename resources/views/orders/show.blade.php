@extends('layouts.app')
@section('title', 'Pesanan ' . $order->code)
@section('content')
@php $u = auth()->user(); $isParticipant = $u->id === $order->client_id || $u->id === $order->editor_id; @endphp
<div class="grid lg:grid-cols-5 gap-6">
    <section class="lg:col-span-3 space-y-4">
        <div class="bg-white rounded-lg shadow p-5">
            <div class="flex justify-between items-start">
                <div>
                    <h1 class="text-xl font-bold">{{ $order->service->title }}</h1>
                    <p class="text-sm text-slate-500 font-mono">{{ $order->code }}</p>
                </div>
                <span class="rounded bg-slate-100 px-2 py-1 text-sm">{{ $order->statusLabel() }}</span>
            </div>
            <dl class="mt-4 text-sm grid grid-cols-2 gap-2">
                <dt class="text-slate-500">Client</dt><dd>{{ $order->client->name }}</dd>
                <dt class="text-slate-500">Editor</dt><dd>{{ $order->editor->name }}</dd>
                <dt class="text-slate-500">Harga</dt><dd>Rp {{ number_format($order->price, 0, ',', '.') }}</dd>
            </dl>
            <h3 class="font-medium mt-4 mb-1 text-sm">Brief</h3>
            <p class="text-sm whitespace-pre-line">{{ $order->brief }}</p>
            @if ($order->delivery_url)
                <p class="mt-4 text-sm">Hasil edit: <a class="text-indigo-600 underline" href="{{ $order->delivery_url }}" target="_blank" rel="noopener">{{ $order->delivery_url }}</a></p>
            @endif
        </div>

        {{-- Aksi client --}}
        @if ($u->id === $order->client_id)
            <div class="flex flex-wrap gap-2">
                @if ($order->status === 'pending_payment')
                    <a href="{{ route('payments.create', $order) }}" class="bg-indigo-600 text-white rounded px-4 py-2 text-sm">Bayar Sekarang (DANA / GoPay)</a>
                    <form method="POST" action="{{ route('orders.cancel', $order) }}">@csrf<button class="border rounded px-4 py-2 text-sm">Batalkan</button></form>
                @elseif ($order->status === 'delivered')
                    <form method="POST" action="{{ route('orders.complete', $order) }}">@csrf<button class="bg-green-600 text-white rounded px-4 py-2 text-sm">Terima Hasil & Selesaikan</button></form>
                @endif
            </div>
        @endif

        {{-- Aksi editor --}}
        @if ($u->id === $order->editor_id)
            @if ($order->status === 'paid')
                <form method="POST" action="{{ route('editor.orders.accept', $order) }}">@csrf<button class="bg-indigo-600 text-white rounded px-4 py-2 text-sm">Terima & Mulai Kerjakan</button></form>
            @elseif ($order->status === 'in_progress')
                <form method="POST" action="{{ route('editor.orders.deliver', $order) }}" class="bg-white rounded-lg shadow p-4 space-y-2">@csrf
                    <label class="text-sm font-medium">Link hasil edit (Drive/Dropbox/YouTube unlisted)</label>
                    <input name="delivery_url" type="url" class="w-full border rounded px-3 py-2" required>
                    <button class="bg-green-600 text-white rounded px-4 py-2 text-sm">Kirim Hasil</button>
                </form>
            @endif
        @endif

        {{-- Riwayat pembayaran --}}
        <div class="bg-white rounded-lg shadow p-5">
            <h3 class="font-medium mb-2 text-sm">Riwayat Pembayaran</h3>
            @forelse ($order->payments->sortByDesc('id') as $p)
                <div class="text-sm flex justify-between border-t py-2">
                    <span>{{ strtoupper($p->method) }} · {{ $p->reference }}</span>
                    <span>Rp {{ number_format($p->amount, 0, ',', '.') }} · {{ $p->status }}{{ $p->paid_at ? ' · ' . $p->paid_at->format('d M Y H:i') : '' }}</span>
                </div>
            @empty
                <p class="text-sm text-slate-500">Belum ada pembayaran.</p>
            @endforelse
        </div>
    </section>

    {{-- Chat --}}
    @if ($isParticipant)
    <section class="lg:col-span-2 bg-white rounded-lg shadow flex flex-col h-[28rem]">
        <div class="p-3 border-b font-medium text-sm">Chat dengan {{ $u->id === $order->client_id ? $order->editor->name : $order->client->name }}</div>
        <div id="chat-box" class="flex-1 overflow-y-auto p-3 space-y-2"></div>
        <form id="chat-form" action="{{ route('chat.store', $order) }}" class="p-3 border-t flex gap-2">
            <input name="body" class="flex-1 border rounded px-3 py-2 text-sm" placeholder="Tulis pesan..." autocomplete="off">
            <button class="bg-indigo-600 text-white rounded px-4 text-sm">Kirim</button>
        </form>
    </section>
    @endif
</div>

@if ($isParticipant)
@push('scripts')
<script>
const box = document.getElementById('chat-box');
const form = document.getElementById('chat-form');
const me = {{ $u->id }};
let last = 0;

async function load() {
    const r = await fetch(`{{ route('chat.index', $order) }}?after=${last}`, { headers: { 'Accept': 'application/json' } });
    if (!r.ok) return;
    const list = await r.json();
    list.forEach(m => {
        last = m.id;
        const row = document.createElement('div');
        row.className = 'flex ' + (m.sender_id === me ? 'justify-end' : 'justify-start');
        const b = document.createElement('div');
        b.className = 'max-w-[75%] rounded-lg px-3 py-2 text-sm ' + (m.sender_id === me ? 'bg-indigo-600 text-white' : 'bg-slate-200');
        b.textContent = m.body;
        row.appendChild(b);
        box.appendChild(row);
    });
    if (list.length) box.scrollTop = box.scrollHeight;
}

form.addEventListener('submit', async (e) => {
    e.preventDefault();
    const input = form.elements.body;
    const body = input.value.trim();
    if (!body) return;
    input.value = '';
    await fetch(form.action, {
        method: 'POST',
        headers: { 'Accept': 'application/json', 'Content-Type': 'application/json',
                   'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content },
        body: JSON.stringify({ body })
    });
    load();
});

load();
setInterval(load, 4000);
</script>
@endpush
@endif
@endsection
