<?php

namespace App\Http\Controllers\edent_projek;

use App\Http\Controllers\Controller;
use App\Models\edent_projek\Sample;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SampleController extends Controller
{
    public function index()
    {
        $samples = Sample::with('editor')->latest()->paginate(9);

        return view('samples.index', compact('samples'));
    }

    public function create()
    {
        return view('samples.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'video'       => 'required|file|mimes:mp4,mov,webm|max:102400', // 100 MB
            'thumbnail'   => 'nullable|image|max:2048',
        ]);

        $sample = new Sample();
        $sample->editor_id   = 1; // sementara; ganti Auth::id() kalau login sudah ada
        $sample->title       = $data['title'];
        $sample->description = $data['description'] ?? null;
        $sample->video_path  = $request->file('video')->store('samples/videos', 'public');

        if ($request->hasFile('thumbnail')) {
            $sample->thumbnail_path = $request->file('thumbnail')->store('samples/thumbnails', 'public');
        }

        $sample->save();

        return redirect()->route('sample.index')->with('success', 'Portfolio berhasil ditambahkan.');
    }

    public function show(Sample $sample)
    {
        $sample->load('editor');

        return view('samples.show', compact('sample'));
    }

    public function edit(Sample $sample)
    {
        return view('samples.edit', compact('sample'));
    }

    public function update(Request $request, Sample $sample)
    {
        $data = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'video'       => 'nullable|file|mimes:mp4,mov,webm|max:102400',
            'thumbnail'   => 'nullable|image|max:2048',
        ]);

        $sample->title       = $data['title'];
        $sample->description = $data['description'] ?? null;

        if ($request->hasFile('video')) {
            Storage::disk('public')->delete($sample->video_path);
            $sample->video_path = $request->file('video')->store('samples/videos', 'public');
        }

        if ($request->hasFile('thumbnail')) {
            if ($sample->thumbnail_path) {
                Storage::disk('public')->delete($sample->thumbnail_path);
            }
            $sample->thumbnail_path = $request->file('thumbnail')->store('samples/thumbnails', 'public');
        }

        $sample->save();

        return redirect()->route('sample.index')->with('success', 'Portfolio berhasil diperbarui.');
    }

    public function destroy(Sample $sample)
    {
        Storage::disk('public')->delete(array_filter([$sample->video_path, $sample->thumbnail_path]));

        $sample->delete();

        return redirect()->route('sample.index')->with('success', 'Portfolio berhasil dihapus.');
    }
}