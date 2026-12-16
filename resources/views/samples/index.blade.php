<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Edent - Sample Video Editor</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
        .feed { height: calc(100dvh - 64px); scroll-snap-type: y mandatory; }
        .feed-item { height: calc(100dvh - 64px); scroll-snap-align: start; scroll-snap-stop: always; }
        .line-clamp-2 { display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
    </style>
</head>

<body class="bg-zinc-950 text-zinc-100 min-h-screen">

    @php
        $who = collect(['editor', 'client', 'admin'])->first(fn ($g) => Auth::guard($g)->check());
        $editorId = Auth::guard('editor')->id();
        $canSave = in_array($who, ['editor', 'client']); // boleh pakai Tonton nanti
    @endphp

    <!-- Navbar -->
    <nav class="sticky top-0 z-40 h-16 bg-zinc-950/90 backdrop-blur border-b border-zinc-800">
        <div class="h-full px-4 flex items-center justify-between gap-4">

            <div class="flex items-center gap-3">
                <!-- Tombol sidebar (layar kecil) -->
                <button id="menu-btn" type="button" aria-label="Menu"
                        class="rounded-full p-2 hover:bg-zinc-800 lg:hidden">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>

                <a href="{{ url('/') }}" class="text-2xl font-bold text-purple-400">edent.</a>
            </div>

            <!-- Pencarian (filter di sisi klien) -->
            <input id="search" type="search" placeholder="Cari judul atau editor"
                   class="hidden sm:block w-full max-w-md rounded-full bg-zinc-900 border border-zinc-700
                          px-4 py-2 text-sm placeholder-zinc-500
                          focus:outline-none focus:border-purple-500">

            <div class="flex items-center gap-2">
                <!-- Ganti tampilan -->
                <div class="flex rounded-full bg-zinc-900 border border-zinc-700 p-1 text-sm">
                    <button type="button" data-view="grid"
                            class="view-btn px-3 py-1 rounded-full font-medium">Grid</button>
                    <button type="button" data-view="feed"
                            class="view-btn px-3 py-1 rounded-full font-medium">Feed</button>
                </div>

                {{-- Hanya editor yang bisa mengunggah --}}
                @auth('editor')
                    <a href="{{ route('sample.create') }}"
                       class="inline-flex items-center rounded-full bg-purple-600 hover:bg-purple-500
                              px-4 py-2 text-sm font-semibold text-white transition">
                        + Unggah
                    </a>
                @endauth

                {{-- Status login --}}
                @if ($who)
                    <span class="hidden lg:inline text-sm text-zinc-400">
                        {{ ucfirst($who) }}: {{ Auth::guard($who)->user()->name }}
                    </span>

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit"
                                class="rounded-full border border-zinc-700 px-4 py-2 text-sm hover:bg-zinc-800">
                            Keluar
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}"
                       class="inline-flex items-center rounded-full bg-purple-600 hover:bg-purple-500
                              px-4 py-2 text-sm font-semibold text-white transition">
                        Masuk
                    </a>
                @endif
            </div>
        </div>
    </nav>

    {{-- Sidebar (Beranda, Histori, Tonton nanti, Video saya, Statistik, dst.) --}}
    @include('partials.sidebar')

    <!-- Form hapus bersama (dipakai grid & feed) -->
    <form id="delete-form" method="POST" class="hidden">
        @csrf
        @method('DELETE')
    </form>

    {{-- ===================== GRID (gaya YouTube) ===================== --}}
    <main id="grid-view" class="lg:pl-60">
        <div class="max-w-7xl mx-auto px-4 py-6">

            @if (session('success'))
                <div class="mb-6 rounded-lg border border-purple-800 bg-purple-950 px-4 py-3 text-sm">
                    {{ session('success') }}
                </div>
            @endif

            @if ($samples->count())
                <div class="grid gap-x-4 gap-y-8 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">

                    @foreach ($samples as $sample)
                        @php $isOwner = $editorId && (int) $editorId === (int) $sample->editor_id; @endphp

                        <article class="sample-card group relative"
                                 data-search="{{ strtolower($sample->title . ' ' . ($sample->editor->name ?? '')) }}">

                            <!-- Thumbnail + pratinjau saat hover -->
                            <a href="{{ route('sample.show', $sample->id) }}"
                               class="preview block relative aspect-video overflow-hidden rounded-xl bg-zinc-800"
                               @if ($sample->video_path ?? false)
                                   data-video="{{ asset('storage/' . $sample->video_path) }}"
                               @endif>

                                @if ($sample->thumbnail_path)
                                    <img src="{{ asset('storage/' . $sample->thumbnail_path) }}"
                                         alt="{{ $sample->title }}"
                                         class="absolute inset-0 w-full h-full object-cover">
                                @else
                                    <div class="absolute inset-0 flex items-center justify-center
                                                bg-purple-950 text-purple-300 text-sm">
                                        Belum ada thumbnail
                                    </div>
                                @endif

                                <video class="absolute inset-0 w-full h-full object-cover opacity-0 transition-opacity"
                                       muted loop playsinline preload="none"></video>
                            </a>

                            <!-- Info -->
                            <div class="flex gap-3 mt-3">
                                <div class="shrink-0 w-9 h-9 rounded-full bg-purple-600
                                            flex items-center justify-center text-sm font-semibold">
                                    {{ strtoupper(substr($sample->editor->name ?? '?', 0, 1)) }}
                                </div>

                                <div class="min-w-0 flex-1">
                                    <a href="{{ route('sample.show', $sample->id) }}"
                                       class="font-semibold leading-snug line-clamp-2 hover:text-purple-300">
                                        {{ $sample->title }}
                                    </a>
                                    <a href="{{ route('channel.show', $sample->editor_id) }}"
   class="mt-1 block text-sm text-zinc-400 hover:text-purple-300">
    {{ $sample->editor->name ?? 'Editor tidak diketahui' }}
</a>
                                    <p class="text-xs text-zinc-500 mt-0.5">
                                        {{ $sample->created_at?->diffForHumans() }}
                                    </p>
                                </div>

                                {{-- Menu aksi: Tonton nanti untuk editor/client, Edit & Hapus hanya pemilik --}}
                                @if ($canSave)
                                    <div class="relative">
                                        <button type="button" class="menu-btn w-8 h-8 rounded-full hover:bg-zinc-800
                                                                      text-zinc-400 text-lg leading-none"
                                                aria-label="Menu aksi">&#8942;</button>

                                        <div class="menu hidden absolute right-0 top-9 z-20 w-40 rounded-lg
                                                    bg-zinc-900 border border-zinc-700 py-1 text-sm shadow-xl">
                                            <a href="{{ route('sample.show', $sample->id) }}"
                                               class="block px-4 py-2 hover:bg-zinc-800">Lihat</a>

                                            <form method="POST" action="{{ route('watchlater.toggle', $sample->id) }}">
                                                @csrf
                                                <button type="submit"
                                                        class="w-full text-left px-4 py-2 hover:bg-zinc-800">
                                                    Tonton nanti
                                                </button>
                                            </form>

                                            @if ($isOwner)
                                                <a href="{{ route('sample.edit', $sample->id) }}"
                                                   class="block px-4 py-2 hover:bg-zinc-800">Edit</a>
                                                <button type="button"
                                                        data-action="{{ route('sample.destroy', $sample->id) }}"
                                                        data-title="{{ $sample->title }}"
                                                        class="delete-btn w-full text-left px-4 py-2 text-red-400 hover:bg-zinc-800">
                                                    Hapus
                                                </button>
                                            @endif
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </article>
                    @endforeach

                </div>

                <p id="no-result" class="hidden text-center text-zinc-500 py-16">
                    Tidak ada video yang cocok dengan pencarian.
                </p>

                <div class="mt-10">
                    {{ $samples->links() }}
                </div>
            @else
                <div class="text-center py-24">
                    <h3 class="text-xl font-semibold">Belum ada sample video</h3>
                    <p class="text-zinc-400 mt-2">Video yang diunggah editor akan tampil di sini.</p>

                    @auth('editor')
                        <a href="{{ route('sample.create') }}"
                           class="inline-block mt-6 rounded-full bg-purple-600 hover:bg-purple-500 px-5 py-2.5 text-sm font-semibold">
                            Unggah video pertama
                        </a>
                    @endauth
                </div>
            @endif
        </div>
    </main>

    {{-- ===================== FEED (gaya TikTok) ===================== --}}
    <section id="feed-view" class="hidden lg:pl-60">
        <div class="feed overflow-y-scroll no-scrollbar bg-black">

            @foreach ($samples as $sample)
                @php $isOwner = $editorId && (int) $editorId === (int) $sample->editor_id; @endphp

                <div class="feed-item relative flex items-center justify-center">

                    @if ($sample->video_path ?? false)
                        <video class="feed-video h-full w-full max-w-md object-contain bg-black"
                               src="{{ asset('storage/' . $sample->video_path) }}"
                               poster="{{ $sample->thumbnail_path ? asset('storage/' . $sample->thumbnail_path) : '' }}"
                               loop muted playsinline preload="metadata"></video>
                    @else
                        <div class="h-full w-full max-w-md flex items-center justify-center bg-zinc-900 text-zinc-500">
                            File video belum tersedia
                        </div>
                    @endif

                    <!-- Overlay info -->
                    <div class="pointer-events-none absolute bottom-0 left-1/2 -translate-x-1/2 w-full max-w-md
                                p-4 pb-6 bg-gradient-to-t from-black/80 to-transparent">
                        <p class="font-semibold">@ {{ $sample->editor->name ?? 'Editor tidak diketahui' }}</p>
                        <p class="mt-1 text-sm font-medium">{{ $sample->title }}</p>
                        <p class="mt-1 text-sm text-zinc-300 line-clamp-2 pr-16">
                            {{ $sample->description ?: 'Tidak ada deskripsi.' }}
                        </p>
                    </div>

                    <!-- Tombol samping -->
                    <div class="absolute bottom-24 right-4 sm:right-auto sm:left-1/2 sm:ml-[13rem]
                                flex flex-col items-center gap-4">
                        <button type="button" class="mute-btn w-11 h-11 rounded-full bg-zinc-800/80 text-xs font-semibold">
                            Suara
                        </button>
                        <a href="{{ route('sample.show', $sample->id) }}"
                           class="w-11 h-11 rounded-full bg-zinc-800/80 text-xs font-semibold flex items-center justify-center">
                            Buka
                        </a>

                        @if ($canSave)
                            <form method="POST" action="{{ route('watchlater.toggle', $sample->id) }}">
                                @csrf
                                <button type="submit"
                                        class="w-11 h-11 rounded-full bg-zinc-800/80 text-xs font-semibold">
                                    Nanti
                                </button>
                            </form>
                        @endif

                        @if ($isOwner)
                            <a href="{{ route('sample.edit', $sample->id) }}"
                               class="w-11 h-11 rounded-full bg-zinc-800/80 text-xs font-semibold flex items-center justify-center">
                                Edit
                            </a>
                            <button type="button"
                                    data-action="{{ route('sample.destroy', $sample->id) }}"
                                    data-title="{{ $sample->title }}"
                                    class="delete-btn w-11 h-11 rounded-full bg-red-600/90 text-xs font-semibold">
                                Hapus
                            </button>
                        @endif
                    </div>
                </div>
            @endforeach

            @if ($samples->hasMorePages())
                <div class="feed-item flex items-center justify-center">
                    <a href="{{ $samples->nextPageUrl() }}"
                       class="rounded-full bg-purple-600 hover:bg-purple-500 px-6 py-3 font-semibold">
                        Muat video berikutnya
                    </a>
                </div>
            @endif
        </div>
    </section>

    <footer class="text-center text-sm text-zinc-600 py-8 lg:pl-60">
        &copy; {{ date('Y') }} Edent — Video Portfolio Platform
    </footer>

    <script>
        /* ---------- Ganti tampilan Grid / Feed ---------- */
        const grid = document.getElementById('grid-view');
        const feed = document.getElementById('feed-view');
        const footer = document.querySelector('footer');
        const viewBtns = document.querySelectorAll('.view-btn');

        function setView(view) {
            const isFeed = view === 'feed';
            grid.classList.toggle('hidden', isFeed);
            feed.classList.toggle('hidden', !isFeed);
            footer.classList.toggle('hidden', isFeed);

            viewBtns.forEach(b => {
                const active = b.dataset.view === view;
                b.classList.toggle('bg-purple-600', active);
                b.classList.toggle('text-white', active);
                b.classList.toggle('text-zinc-400', !active);
            });

            if (!isFeed) document.querySelectorAll('.feed-video').forEach(v => v.pause());
            try { localStorage.setItem('edent-view', view); } catch (e) {}
        }

        viewBtns.forEach(b => b.addEventListener('click', () => setView(b.dataset.view)));
        let savedView = 'grid';
        try { savedView = localStorage.getItem('edent-view') || 'grid'; } catch (e) {}
        setView(savedView);

        /* ---------- Pratinjau video saat hover (grid) ---------- */
        document.querySelectorAll('.preview[data-video]').forEach(el => {
            const video = el.querySelector('video');
            el.addEventListener('mouseenter', () => {
                if (!video.src) video.src = el.dataset.video;
                video.style.opacity = 1;
                video.play().catch(() => {});
            });
            el.addEventListener('mouseleave', () => {
                video.pause();
                video.style.opacity = 0;
            });
        });

        /* ---------- Menu aksi (grid) ---------- */
        document.addEventListener('click', e => {
            const btn = e.target.closest('.menu-btn');
            document.querySelectorAll('.menu').forEach(m => {
                if (!btn || m !== btn.nextElementSibling) m.classList.add('hidden');
            });
            if (btn) btn.nextElementSibling.classList.toggle('hidden');
        });

        /* ---------- Pencarian ---------- */
        const search = document.getElementById('search');
        search?.addEventListener('input', () => {
            const q = search.value.trim().toLowerCase();
            let shown = 0;
            document.querySelectorAll('.sample-card').forEach(card => {
                const match = card.dataset.search.includes(q);
                card.classList.toggle('hidden', !match);
                if (match) shown++;
            });
            document.getElementById('no-result')?.classList.toggle('hidden', shown > 0);
        });

        /* ---------- Feed: putar otomatis video yang terlihat ---------- */
        const observer = new IntersectionObserver(entries => {
            entries.forEach(entry => {
                const v = entry.target;
                if (entry.isIntersecting) v.play().catch(() => {});
                else { v.pause(); v.currentTime = 0; }
            });
        }, { threshold: 0.7 });

        document.querySelectorAll('.feed-video').forEach(v => {
            observer.observe(v);
            v.addEventListener('click', () => v.paused ? v.play() : v.pause());
        });

        document.querySelectorAll('.mute-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                const video = btn.closest('.feed-item').querySelector('video');
                if (!video) return;
                video.muted = !video.muted;
                btn.textContent = video.muted ? 'Suara' : 'Bisu';
            });
        });

        /* ---------- Hapus dengan SweetAlert ---------- */
        document.querySelectorAll('.delete-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                Swal.fire({
                    title: 'Hapus video ini?',
                    text: btn.dataset.title,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#dc2626',
                    cancelButtonColor: '#52525b',
                    confirmButtonText: 'Hapus',
                    cancelButtonText: 'Batal',
                    background: '#18181b',
                    color: '#f4f4f5'
                }).then(result => {
                    if (result.isConfirmed) {
                        const form = document.getElementById('delete-form');
                        form.action = btn.dataset.action;
                        form.submit();
                    }
                });
            });
        });
    </script>

    @if (session('success'))
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Berhasil',
                text: @json(session('success')),
                timer: 2000,
                showConfirmButton: false,
                background: '#18181b',
                color: '#f4f4f5'
            });
        </script>
    @endif

</body>
</html>