<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin</title>

    @vite('resources/css/app.css')
</head>
<body class="min-h-screen bg-gradient-to-br from-slate-950 via-slate-900 to-slate-800 text-white">

<div class="flex min-h-screen items-center justify-center px-4 py-10">
    <div class="w-full max-w-md rounded-[2rem] border border-white/10 bg-white/10 p-8 shadow-2xl shadow-slate-950/20 backdrop-blur-lg">
        <div class="mb-8 text-center">
            <p class="text-sm uppercase tracking-[0.4em] text-slate-300">SneakersApp</p>
            <h1 class="mt-4 text-3xl font-semibold text-white">Admin Login</h1>
            <p class="mt-2 text-sm text-slate-300">Masuk untuk mengelola stok, kategori, dan laporan.</p>
        </div>

        @if(session('error'))
            <div class="mb-4 rounded-2xl bg-rose-500/10 px-4 py-3 text-sm text-rose-200 ring-1 ring-rose-200/20">
                {{ session('error') }}
            </div>
        @endif

        <form action="/login" method="POST">
            @csrf

            <div class="mb-4">
                <label class="mb-2 block text-sm font-medium text-slate-100">Username</label>
                <input type="text" name="username" class="w-full rounded-2xl border border-white/10 bg-slate-950/70 px-4 py-3 text-white placeholder-slate-400 outline-none focus:border-sky-400 focus:ring-2 focus:ring-sky-400/20" placeholder="Masukkan username">
            </div>

            <div class="mb-6">
                <label class="mb-2 block text-sm font-medium text-slate-100">Password</label>
                <input type="password" name="password" class="w-full rounded-2xl border border-white/10 bg-slate-950/70 px-4 py-3 text-white placeholder-slate-400 outline-none focus:border-sky-400 focus:ring-2 focus:ring-sky-400/20" placeholder="Masukkan password">
            </div>

            <button type="submit" class="w-full rounded-2xl bg-sky-500 px-4 py-3 text-sm font-semibold text-slate-950 transition hover:bg-sky-400">
                Login
            </button>
        </form>
    </div>
</div>

</body>
</html>