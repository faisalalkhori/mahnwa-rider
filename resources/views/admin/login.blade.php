<!DOCTYPE html>
<html lang="id" class="dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login — Manhwa Riders</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="min-h-screen bg-[#09090b] text-zinc-100 flex items-center justify-center px-5 antialiased">
    <div class="w-full max-w-md rounded-2xl bg-zinc-900/90 border border-zinc-800 p-7 shadow-2xl">
        <div class="text-center mb-6">
            <h1 class="text-2xl font-bold text-white">Admin Portal</h1>
            <p class="text-sm text-zinc-400 mt-1">Manhwa Riders Control Panel</p>
        </div>

        @if ($errors->any())
            <div class="mb-4 rounded-xl bg-red-950/60 border border-red-800/70 px-4 py-3 text-sm text-red-300">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('admin.login.submit') }}" class="space-y-4">
            @csrf

            <div>
                <label class="block text-sm text-zinc-400 mb-1.5">Email Admin</label>
                <input type="email" name="email" value="{{ old('email') }}" required autofocus
                    placeholder="masukan email"
                    class="w-full rounded-xl bg-zinc-950 border border-zinc-800 focus:border-zinc-500 focus:outline-none px-4 py-2.5 text-sm text-white">
            </div>

            <div>
                <label class="block text-sm text-zinc-400 mb-1.5">Password</label>
                <input type="password" name="password" required
                    placeholder="••••••••"
                    class="w-full rounded-xl bg-zinc-950 border border-zinc-800 focus:border-zinc-500 focus:outline-none px-4 py-2.5 text-sm text-white">
            </div>

            <button type="submit"
                class="w-full rounded-xl bg-white text-zinc-950 font-semibold py-2.5 text-sm hover:bg-zinc-200 transition cursor-pointer">
                Masuk ke Dashboard
            </button>
        </form>

        <div class="mt-6 text-center">
            <a href="{{ route('welcome') }}" class="text-xs text-zinc-500 hover:text-zinc-300 transition">
                ← Kembali ke Halaman Utama
            </a>
        </div>
    </div>
</body>

</html>