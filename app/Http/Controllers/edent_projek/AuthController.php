<?php

namespace App\Http\Controllers\edent_projek;

use App\Http\Controllers\Controller;
use App\Models\edent_projek\Client;
use App\Models\edent_projek\Editor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'role'     => 'required|in:editor,client,admin',
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        $guard = $data['role'];

        if (Auth::guard($guard)->attempt([
            'email'    => $data['email'],
            'password' => $data['password'],
        ])) {
            $request->session()->regenerate();

            return $guard === 'admin'
                ? redirect()->route('admin.dashboard')
                : redirect()->route('sample.index');
        }

        return back()->withInput($request->only('email', 'role'))
            ->withErrors(['email' => 'Email, password, atau peran tidak cocok.']);
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'role'     => 'required|in:editor,client',
            'name'     => 'required|string|max:255',
            'email'    => ['required', 'email', Rule::unique($request->role === 'editor' ? 'editor' : 'client', 'email')],
            'password' => 'required|min:8|confirmed',
        ]);

        $model = $data['role'] === 'editor' ? Editor::class : Client::class;

        $user = $model::create([
            'name'     => $data['name'],
            'email'    => $data['email'],
            'password' => $data['password'],
        ]);

        Auth::guard($data['role'])->login($user);
        $request->session()->regenerate();

        return redirect()->route('sample.index')->with('success', 'Akun berhasil dibuat.');
    }

    public function logout(Request $request)
    {
        foreach (['editor', 'client', 'admin'] as $guard) {
            Auth::guard($guard)->logout();
        }

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}