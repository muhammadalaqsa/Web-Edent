<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk — Edent</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="flex min-h-screen items-center justify-center bg-slate-950 px-6 text-white">

    <div class="w-full max-w-md">
        <a href="{{ route('sample.index') }}" class="mb-8 block text-center text-3xl font-black tracking-tight text-cyan-400">
            Edent<span class="text-white">.</span>
        </a>

        <div class="rounded-2xl border border-slate-800 bg-slate-900 p-8">
            <h1 class="mb-6 text-2xl font-bold">Masuk</h1>

            @if($errors->any())
                <div class="mb-5 rounded-lg border border-red-900 bg-red-950 p-4 text-sm text-red-300">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('login') }}" method="POST" class="space-y-5">
                @csrf

                <div>
                    <label class="mb-2 block text-sm font-semibold text-slate-300">Masuk sebagai</label>
                    <select name="role" class="w-full rounded-lg border border-slate-700 bg-slate-950 px-4 py-3">
                        @foreach(['client' => 'Client', 'editor' => 'Editor', 'admin' => 'Admin'] as $val => $label)
                            <option value="{{ $val }}" @selected(old('role', 'client') === $val)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="mb-2 block text-sm font-semibold text-slate-300">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" required
                           class="w-full rounded-lg border border-slate-700 bg-slate-950 px-4 py-3 focus:border-cyan-400 focus:outline-none">
                </div>

                <div>
                    <label class="mb-2 block text-sm font-semibold text-slate-300">Password</label>
                    <input type="password" name="password" required
                           class="w-full rounded-lg border border-slate-700 bg-slate-950 px-4 py-3 focus:border-cyan-400 focus:outline-none">
                </div>

                <button type="submit" class="w-full rounded-lg bg-cyan-400 px-5 py-3 font-bold text-slate-950 hover:bg-cyan-300">
                    Masuk
                </button>
            </form>
        </div>
    </div>

</body>
</html>