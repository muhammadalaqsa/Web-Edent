@extends('layouts.app')
@section('title', 'Pesan')

@section('content')
<div class="grid h-[calc(100dvh-10rem)] min-h-[28rem] overflow-hidden rounded-2xl border border-zinc-800 md:grid-cols-[18rem_1fr]">

    {{-- Daftar percakapan --}}
    <aside class="{{ $active ? 'hidden md:block' : '' }} min-h-0 overflow-y-auto border-r border-zinc-800 bg-zinc-900">
        <h1 class="px-4 py-4 text-lg font-bold">Pesan</h1>

        @forelse ($chats as $c)
            <a href="{{ route('chat.show', $c->chat_id) }}"
               class="flex items-center gap-3 px-4 py-3 hover:bg-zinc-800 {{ $active && $active->chat_id == $c->chat_id ? 'bg-zinc-800' : '' }}">
                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-purple-600 font-semibold">
                    {{ strtoupper(substr($c->name, 0, 1)) }}
                </div>
                <div class="min-w-0 flex-1">
                    <p class="truncate font-medium">{{ $c->name }}</p>
                    <p class="truncate text-sm text-zinc-500">{{ $c->last_message ?: 'Belum ada pesan' }}</p>
                </div>
                @if ($c->unread > 0)
                    <span class="rounded-full bg-purple-600 px-2 py-0.5 text-xs font-semibold">{{ $c->unread }}</span>
                @endif
            </a>
        @empty
            <p class="px-4 py-8 text-sm text-zinc-500">
                {{ $role === 'client' ? 'Mulai chat dari halaman channel seorang editor.' : 'Belum ada client yang menghubungimu.' }}
            </p>
        @endforelse
    </aside>

    {{-- Ruang chat --}}
    <section class="{{ $active ? 'flex' : 'hidden md:flex' }} min-h-0 flex-col bg-zinc-950">
        @if ($active)
            <header class="flex items-center gap-3 border-b border-zinc-800 px-4 py-3">
                <a href="{{ route('chat.index') }}" class="text-zinc-400 hover:text-white md:hidden" aria-label="Kembali">&larr;</a>
                <div class="flex h-9 w-9 items-center justify-center rounded-full bg-purple-600 text-sm font-semibold">
                    {{ strtoupper(substr($partner->name ?? '?', 0, 1)) }}
                </div>
                @if ($other === 'editor')
                    <a href="{{ route('channel.show', $partner->editor_id) }}" class="font-semibold hover:text-purple-300">{{ $partner->name }}</a>
                @else
                    <span class="font-semibold">{{ $partner->name ?? 'Client' }}</span>
                @endif
            </header>

            <div id="msgs" class="min-h-0 flex-1 space-y-2 overflow-y-auto px-4 py-4"></div>

            <form id="send-form" class="flex items-end gap-2 border-t border-zinc-800 p-3">
                <textarea id="content" rows="1" maxlength="2000" placeholder="Tulis pesan..."
                          class="max-h-32 flex-1 resize-none rounded-2xl border border-zinc-700 bg-zinc-900 px-4 py-2 text-sm
                                 placeholder-zinc-500 focus:border-purple-500 focus:outline-none"></textarea>
                <button class="rounded-full bg-purple-600 px-5 py-2 text-sm font-semibold hover:bg-purple-500">Kirim</button>
            </form>
        @else
            <div class="m-auto px-6 text-center text-zinc-500">Pilih percakapan untuk mulai chat.</div>
        @endif
    </section>
</div>

@if ($active)
<script>
    const chatId = {{ $active->chat_id }};
    const base = @json(url('/pesan'));
    const token = @json(csrf_token());
    const box = document.getElementById('msgs');
    const input = document.getElementById('content');
    const seen = new Set();
    let last = 0;

    function add(m) {
        if (seen.has(m.id)) return;
        seen.add(m.id);
        last = Math.max(last, m.id);

        const row = document.createElement('div');
        row.className = 'flex ' + (m.mine ? 'justify-end' : 'justify-start');
        const bubble = document.createElement('div');
        bubble.className = 'max-w-[75%] rounded-2xl px-4 py-2 text-sm ' +
            (m.mine ? 'bg-purple-600 text-white' : 'bg-zinc-800 text-zinc-100');
        const text = document.createElement('p');
        text.className = 'whitespace-pre-wrap break-words';
        text.textContent = m.content;               // textContent: aman dari XSS
        const time = document.createElement('p');
        time.className = 'mt-1 text-right text-[10px] opacity-60';
        time.textContent = m.time;
        bubble.append(text, time);
        row.append(bubble);
        box.append(row);
    }

    function scrollBottom() { box.scrollTop = box.scrollHeight; }

    @json($messages).forEach(add);
    scrollBottom();

    async function poll() {
        try {
            const r = await fetch(`${base}/${chatId}/pesan?after=${last}`, { headers: { Accept: 'application/json' } });
            if (!r.ok) return;
            const rows = await r.json();
            const atBottom = box.scrollHeight - box.scrollTop - box.clientHeight < 80;
            rows.forEach(add);
            if (rows.length && atBottom) scrollBottom();
        } catch (e) {}
    }
    setInterval(poll, 3000);

    async function send() {
        const content = input.value.trim();
        if (!content) return;
        input.value = '';
        const r = await fetch(`${base}/${chatId}/kirim`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', Accept: 'application/json', 'X-CSRF-TOKEN': token },
            body: JSON.stringify({ content }),
        });
        if (r.ok) { add(await r.json()); scrollBottom(); }
        else { input.value = content; alert('Pesan gagal terkirim. Coba lagi.'); }
    }

    document.getElementById('send-form').addEventListener('submit', e => { e.preventDefault(); send(); });
    input.addEventListener('keydown', e => { if (e.key === 'Enter' && !e.shiftKey) { e.preventDefault(); send(); } });
</script>
@endif
@endsection
