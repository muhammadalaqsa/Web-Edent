<?php

namespace App\Http\Controllers;

use App\Models\Sample;
use App\Models\User;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $editors = User::where('role', 'editor')
            ->when($request->q, fn ($q, $s) => $q->where('name', 'like', "%$s%"))
            ->withMin(['services as min_price' => fn ($q) => $q->where('is_active', true)], 'price')
            ->withCount('samples')
            ->latest()->paginate(12)->withQueryString();

        $featured = Sample::with('editor')->latest()->take(6)->get();

        return view('editors.index', compact('editors', 'featured'));
    }

    public function show(User $editor)
    {
        abort_unless($editor->role === 'editor', 404);

        return view('editors.show', [
            'editor'   => $editor,
            'services' => $editor->services()->where('is_active', true)->get(),
            'samples'  => $editor->samples()->latest()->get(),
        ]);
    }
}
