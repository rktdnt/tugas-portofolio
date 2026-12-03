<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Login Control Panel — {{ config('app.name') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-apple-canvas text-palette-silver font-sans antialiased min-h-screen flex items-center justify-center p-4 relative overflow-hidden">

    <div class="fixed inset-0 pointer-events-none -z-10 overflow-hidden bg-[#121212]" aria-hidden="true">
        <div class="animate-liquid-1 absolute -top-[10%] left-[15%] w-[480px] h-[480px] rounded-full bg-[radial-gradient(circle,rgba(252,252,252,0.12)_0%,transparent_70%)] blur-[95px]"></div>
        <div class="animate-liquid-2 absolute bottom-[5%] right-[10%] w-[460px] h-[460px] rounded-full bg-[radial-gradient(circle,rgba(171,171,171,0.10)_0%,transparent_70%)] blur-[95px]"></div>
    </div>

    <div class="w-full max-w-md p-6 sm:p-8 bg-apple-glassBase backdrop-blur-2xl border border-apple-borderRim rounded-3xl shadow-glass-lg apple-glass-rim space-y-6">
        <div class="space-y-2 text-center">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-[11px] font-mono text-palette-light bg-white/[0.06] border border-apple-borderRim">
                // backend control panel
            </div>
            <h1 class="text-2xl font-extrabold text-palette-light tracking-tight">Masuk ke Admin</h1>
            <p class="text-xs text-palette-silver">Kelola profil, proyek, keahlian, dan pesan kontak portofolio.</p>
        </div>

        @if (session('success'))
            <div class="p-3.5 rounded-xl border bg-emerald-950/40 border-emerald-500/40 text-emerald-200 text-xs font-medium">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="p-3.5 rounded-xl border bg-rose-950/40 border-rose-500/40 text-rose-200 text-xs space-y-1">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form action="{{ route('admin.login.submit') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label for="email" class="block text-xs font-medium text-palette-light mb-1.5">Email Admin</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email', 'admin@rypl.my.id') }}"
                    required
                    autofocus
                    class="w-full px-4 py-3 bg-white/[0.04] border border-apple-borderRim rounded-xl text-palette-light text-sm focus:outline-none focus:border-palette-light focus:ring-2 focus:ring-white/20"
                />
            </div>

            <div>
                <label for="password" class="block text-xs font-medium text-palette-light mb-1.5">Password</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    required
                    placeholder="••••••••"
                    class="w-full px-4 py-3 bg-white/[0.04] border border-apple-borderRim rounded-xl text-palette-light text-sm focus:outline-none focus:border-palette-light focus:ring-2 focus:ring-white/20"
                />
            </div>

            <label class="flex items-center gap-2 text-xs text-palette-silver cursor-pointer">
                <input type="checkbox" name="remember" value="1" class="accent-white w-4 h-4" />
                <span>Ingat sesi login saya</span>
            </label>

            <button type="submit"
                    class="w-full py-3 px-6 rounded-full font-bold text-sm text-palette-dark bg-palette-light border border-white/60 hover:bg-[#e5e5e5] transition-all shadow-palette-glow cursor-pointer">
                Masuk Control Panel &rarr;
            </button>
        </form>

        <div class="p-3 rounded-xl bg-white/[0.03] border border-white/10 text-[11px] font-mono text-palette-silver text-center space-y-0.5">
            <div>Default Local Admin:</div>
            <div class="text-palette-light">admin@rypl.my.id / password123</div>
        </div>

        <div class="text-center">
            <a href="{{ route('home') }}" class="text-xs font-mono text-palette-silver hover:text-palette-light underline">
                &larr; Kembali ke Beranda Portofolio
            </a>
        </div>
    </div>

</body>
</html>
