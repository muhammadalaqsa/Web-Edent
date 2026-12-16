<?php

namespace App\Http\Controllers\Editor;

use App\Http\Controllers\Controller;
use App\Models\Sample;
use App\Models\Service;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    public function index(Request $request)
    {
        $u = $request->user();
        return view('editor.catalog', ['services' => $u->services()->latest()->get(), 'samples' => $u->samples()->latest()->get()]);
    }

    public function storeService(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|max:120', 'description' => 'nullable|max:1000',
            'price' => 'required|integer|min:10000', 'delivery_days' => 'required|integer|min:1|max:60',
        ]);
        $request->user()->services()->create($data);
        return back()->with('ok', 'Layanan ditambahkan.');
    }

    public function toggleService(Request $request, Service $service)
    {
        abort_unless($service->editor_id === $request->user()->id, 403);
        $service->update(['is_active' => ! $service->is_active]);
        return back();
    }

    public function destroyService(Request $request, Service $service)
    {
        abort_unless($service->editor_id === $request->user()->id, 403);
        $service->update(['is_active' => false]); // tidak dihapus agar history pesanan tetap utuh
        return back()->with('ok', 'Layanan dinonaktifkan.');
    }

    public function storeSample(Request $request)
    {
        $data = $request->validate(['title' => 'required|max:120', 'video_url' => 'required|url|max:500']);
        $request->user()->samples()->create($data);
        return back()->with('ok', 'Sample ditambahkan.');
    }

    public function destroySample(Request $request, Sample $sample)
    {
        abort_unless($sample->editor_id === $request->user()->id, 403);
        $sample->delete();
        return back()->with('ok', 'Sample dihapus.');
    }
}
