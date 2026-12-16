@php
    $role = collect(['editor', 'client', 'admin'])->first(fn ($g) => auth($g)->check());
    $unread = in_array($role, ['editor', 'client']) ? \App\Http\Controllers\edent_projek\ChatController::unreadCount() : 0;
    $icons = [
        'home'     => 'M3 12l9-9 9 9M5 10v10h5v-6h4v6h5V10',
        'user'     => 'M12 12a4 4 0 100-8 4 4 0 000 8zM4 21a8 8 0 0116 0',
        'clock'    => 'M12 21a9 9 0 100-18 9 9 0 000 18zM12 7v5l3 2',
        'bookmark' => 'M6 3h12v18l-6-4-6 4V3z',
        'users'    => 'M9 11a3 3 0 100-6 3 3 0 000 6zM3 20a6 6 0 0112 0M17 11a3 3 0 100-6M21 20a6 6 0 00-4-5.6',
        'video'    => 'M4 6h11v12H4zM15 10l5-3v10l-5-3',
        'chart'    => 'M4 20V10M10 20V4M16 20v-8M22 20H2',
        'channel'  => 'M4 5h16v11H4zM8 20h8M12 16v4',
        'chat'     => 'M4 5h16v11H9l-5 4V5z',
    ];

    // Tiap item: [route, label, icon, parameter route (opsional)]
    $main = [['sample.index', 'Beranda', 'home']];

    $you = [];
    if (in_array($role, ['editor', 'client'])) {
        $you[] = ['account', 'Info akun', 'user'];
        $you[] = ['history', 'Histori', 'clock'];
        $you[] = ['watchlater', 'Tonton nanti', 'bookmark'];
        $you[] = ['chat.index', 'Pesan', 'chat'];
    }
    if ($role === 'client') $you[] = ['hired', 'Editor yang pernah di-hire', 'users'];

    $studio = [];
    if ($role === 'editor') {
        $studio[] = ['channel.show', 'Channel saya', 'channel', auth('editor')->id()];
        $studio[] = ['my.videos', 'Video saya', 'video'];
        $studio[] = ['stats', 'Statistik pemasukan', 'chart'];
    }
    if ($role === 'admin') $studio[] = ['admin.dashboard', 'Laporan admin', 'chart'];
@endphp

<aside id="sidebar" class="fixed bottom-0 left-0 top-16 z-30 w-60 -translate-x-full overflow-y-auto border-r border-zinc-800 bg-zinc-950 px-3 py-4 transition-transform lg:translate-x-0">
    @foreach ([[null, $main], ['Anda', $you], ['Studio', $studio]] as [$heading, $items])
        @if (count($items))
            <div class="{{ $heading ? 'mt-4 border-t border-zinc-800 pt-4' : '' }}">
                @if ($heading)<p class="px-3 pb-2 font-semibold">{{ $heading }}</p>@endif
                @foreach ($items as $item)
                    @php
                        [$route, $label, $icon] = $item;
                        $param = $item[3] ?? null;
                        $active = request()->routeIs($route) && ($param === null || (int) request()->route('id') === (int) $param);
                        if ($route === 'chat.index' && request()->routeIs('chat.show')) $active = true;
                    @endphp
                    <a href="{{ $param !== null ? route($route, $param) : route($route) }}"
                       class="flex items-center gap-4 rounded-lg px-3 py-2 text-sm {{ $active ? 'bg-zinc-800 font-semibold text-white' : 'text-zinc-300 hover:bg-zinc-900' }}">
                        <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="{{ $icons[$icon] }}"/></svg>
                        <span>{{ $label }}</span>
                        @if ($route === 'chat.index' && $unread > 0)
                            <span class="ml-auto rounded-full bg-purple-600 px-2 py-0.5 text-xs font-semibold">{{ $unread }}</span>
                        @endif
                    </a>
                @endforeach
            </div>
        @endif
    @endforeach

    @unless ($role)
        <div class="mt-4 border-t border-zinc-800 px-3 pt-4 text-sm text-zinc-400">
            <p>Masuk untuk melihat histori dan daftar tonton nanti.</p>
            <a href="{{ route('login') }}" class="mt-3 inline-block rounded-full border border-purple-500 px-4 py-1.5 font-semibold text-purple-300 hover:bg-purple-950">Masuk</a>
        </div>
    @endunless
</aside>

<script>
    document.getElementById('menu-btn')?.addEventListener('click', () =>
        document.getElementById('sidebar').classList.toggle('-translate-x-full'));
</script>
