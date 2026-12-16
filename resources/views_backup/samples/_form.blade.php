@php $isEdit = isset($sample); @endphp

@if($errors->any())
    <div class="mb-6 rounded-lg border border-red-900 bg-red-950 p-4 text-sm text-red-300">
        <ul class="list-inside list-disc">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="mb-5">
    <label class="mb-2 block text-sm font-semibold text-slate-300">Judul</label>
    <input type="text" name="title" value="{{ old('title', $sample->title ?? '') }}"
           class="w-full rounded-lg border border-slate-700 bg-slate-900 px-4 py-3 text-white focus:border-cyan-400 focus:outline-none">
</div>

<div class="mb-5">
    <label class="mb-2 block text-sm font-semibold text-slate-300">Deskripsi</label>
    <textarea name="description" rows="4"
              class="w-full rounded-lg border border-slate-700 bg-slate-900 px-4 py-3 text-white focus:border-cyan-400 focus:outline-none">{{ old('description', $sample->description ?? '') }}</textarea>
</div>

<div class="mb-5">
    <label class="mb-2 block text-sm font-semibold text-slate-300">
        Video (mp4, mov, webm, maks 100 MB){{ $isEdit ? ' — kosongkan jika tidak diganti' : '' }}
    </label>
    <input type="file" name="video" accept="video/mp4,video/quicktime,video/webm"
           class="w-full rounded-lg border border-slate-700 bg-slate-900 px-4 py-3 text-sm text-slate-300">
</div>

<div class="mb-8">
    <label class="mb-2 block text-sm font-semibold text-slate-300">
        Thumbnail (opsional, maks 2 MB){{ $isEdit ? ' — kosongkan jika tidak diganti' : '' }}
    </label>
    @if($isEdit && $sample->thumbnail_path)
        <img src="{{ asset('storage/' . $sample->thumbnail_path) }}" class="mb-3 h-32 rounded-lg object-cover" alt="Thumbnail saat ini">
    @endif
    <input type="file" name="thumbnail" accept="image/*"
           class="w-full rounded-lg border border-slate-700 bg-slate-900 px-4 py-3 text-sm text-slate-300">
</div>

<div class="flex gap-3">
    <button type="submit" class="rounded-lg bg-cyan-400 px-5 py-3 font-bold text-slate-950 hover:bg-cyan-300">
        {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Portfolio' }}
    </button>
    <a href="{{ route('sample.index') }}" class="rounded-lg border border-slate-700 px-5 py-3 hover:bg-slate-800">Batal</a>
</div>