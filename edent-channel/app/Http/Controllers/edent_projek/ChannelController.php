<?php

namespace App\Http\Controllers\edent_projek;

use App\Http\Controllers\Controller;
use App\Models\edent_projek\Editor;
use App\Models\edent_projek\Sample;
use Illuminate\Support\Facades\DB;

class ChannelController extends Controller
{
    public function show(int $id)
    {
        $editor = Editor::where('editor_id', $id)->firstOrFail();

        return view('channel.show', [
            'editor'   => $editor,
            'videos'   => Sample::where('editor_id', $editor->editor_id)->latest()->get(),
            'services' => DB::table('service')->where('editor_id', $editor->editor_id)->orderBy('price')->get(),
        ]);
    }
}
