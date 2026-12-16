<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()    { return view('auth.login'); }
    public function showRegister() { return view('auth.register'); }

    public function login(Request $request)
    {
        $cred = $request->validate(['email' => 'required|email', 'password' => 'required']);

        if (! Auth::attempt($cred, $request->boolean('remember'))) {
            return back()->withErrors(['email' => 'Email atau password salah.'])->onlyInput('email');
        }
        $request->session()->regenerate();

        return redirect()->intended($this->home());
    }

    /** Pendaftaran publik selalu membuat akun CLIENT. Editor dibuat oleh admin. */
    public function register(Request $request)
{
    $data = $request->validate([
        'name'     => 'required|string|max:100',
        'email'    => 'required|email|max:150|unique:users',
        'password' => 'required|min:8|confirmed',
        'role'     => 'required|in:client,editor',   // admin tidak boleh daftar sendiri
        'bio'      => 'nullable|string|max:1000',
    ]);

    if ($data['role'] !== 'editor') {
        unset($data['bio']);
    }

    $user = User::create($data);
    Auth::login($user);
    $request->session()->regenerate();

    if ($user->isEditor()) {
        return redirect()->route('editor.catalog')
            ->with('ok', 'Akun editor dibuat. Tambahkan layanan dan sample agar muncul di daftar editor.');
    }

    return redirect()->intended(route('home'))
        ->with('ok', 'Akun client berhasil dibuat. Silakan lanjutkan pemesanan.');
}

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }

    private function home(): string
    {
        return match (auth()->user()->role) {
            'admin'  => route('admin.dashboard'),
            'editor' => route('editor.dashboard'),
            default  => route('home'),
        };
    }
}
