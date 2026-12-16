<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class EditorController extends Controller
{
    public function create() { return view('admin.editor-create'); }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|max:100', 'email' => 'required|email|unique:users',
            'password' => 'required|min:8', 'bio' => 'nullable|max:1000',
        ]);
        User::create($data + ['role' => 'editor']);

        return redirect()->route('admin.dashboard')->with('ok', 'Akun editor dibuat.');
    }
}
