<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>@yield('title', 'Control Panel') — {{ config('app.name') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-apple-canvas text-palette-silver font-sans antialiased min-h-screen flex">
@php
    $unreadMessagesCount = \App\Models\ContactMessage::query()->unread()->count();
@endphp

    {{-- Sidebar --}}
    <aside class="w-64 shrink-0 bg-palette-dark/90 backdrop-blur-2xl border-r border-apple-borderRim flex flex-col justify-between min-h-screen">
        <div>
            <div class="p-6 border-b border-apple-borderSubtle">
                <a href="{{ route('admin.dashboard') }}" class="block">
                    <div class="text-[11px] font-mono text-palette-silver uppercase tracking-widest">// control panel</div>
                    <div class="text-lg font-bold text-palette-light tracking-tight mt-0.5">Raya Portfolio</div>
                </a>
            </div>

            <nav class="p-4 space-y-1.5 text-sm">
                <a href="{{ route('admin.dashboard') }}"
                   class="flex items-center justify-between px-3.5 py-2.5 rounded-xl transition-all {{ request()->routeIs('admin.dashboard') ? 'bg-palette-light text-palette-dark font-bold shadow-palette-glow' : 'text-palette-silver hover:bg-white/[0.06] hover:text-palette-light' }}">
                    <span>Dashboard</span>
                </a>
                <a href="{{ route('admin.profile.edit') }}"
                   class="flex items-center justify-between px-3.5 py-2.5 rounded-xl transition-all {{ request()->routeIs('admin.profile.*') ? 'bg-palette-light text-palette-dark font-bold shadow-palette-glow' : 'text-palette-silver hover:bg-white/[0.06] hover:text-palette-light' }}">
                    <span>Profil Pribadi</span>
                </a>
                <a href="{{ route('admin.projects.index') }}"
                   class="flex items-center justify-between px-3.5 py-2.5 rounded-xl transition-all {{ request()->routeIs('admin.projects.*') ? 'bg-palette-light text-palette-dark font-bold shadow-palette-glow' : 'text-palette-silver hover:bg-white/[0.06] hover:text-palette-light' }}">
                    <span>Proyek Portofolio</span>
                </a>
                <a href="{{ route('admin.skills.index') }}"
                   class="flex items-center justify-between px-3.5 py-2.5 rounded-xl transition-all {{ request()->routeIs('admin.skills.*') ? 'bg-palette-light text-palette-dark font-bold shadow-palette-glow' : 'text-palette-silver hover:bg-white/[0.06] hover:text-palette-light' }}">
                    <span>Skill &amp; Metodologi</span>
                </a>
                <a href="{{ route('admin.educations.index') }}"
                   class="flex items-center justify-between px-3.5 py-2.5 rounded-xl transition-all {{ request()->routeIs('admin.educations.*') ? 'bg-palette-light text-palette-dark font-bold shadow-palette-glow' : 'text-palette-silver hover:bg-white/[0.06] hover:text-palette-light' }}">
                    <span>Pendidikan</span>
                </a>
                <a href="{{ route('admin.experiences.index') }}"
                   class="flex items-center justify-between px-3.5 py-2.5 rounded-xl transition-all {{ request()->routeIs('admin.experiences.*') ? 'bg-palette-light text-palette-dark font-bold shadow-palette-glow' : 'text-palette-silver hover:bg-white/[0.06] hover:text-palette-light' }}">
                    <span>Pengalaman</span>
                </a>
                <a href="{{ route('admin.messages.index') }}"
                   class="flex items-center justify-between px-3.5 py-2.5 rounded-xl transition-all {{ request()->routeIs('admin.messages.*') ? 'bg-palette-light text-palette-dark font-bold shadow-palette-glow' : 'text-palette-silver hover:bg-white/[0.06] hover:text-palette-light' }}">
                    <span>Pesan Masuk</span>
                    @if ($unreadMessagesCount > 0)
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-mono font-bold {{ request()->routeIs('admin.messages.*') ? 'bg-palette-dark text-palette-light' : 'bg-palette-light text-palette-dark' }}">
                            {{ $unreadMessagesCount }}
                        </span>
                    @endif
                </a>
            </nav>
        </div>

        <div class="p-4 border-t border-apple-borderSubtle space-y-2">
            <a href="{{ route('home') }}" target="_blank" rel="noopener noreferrer"
               class="block w-full text-center px-3 py-2 rounded-xl text-xs font-mono text-palette-light bg-white/[0.06] border border-apple-borderRim hover:bg-white/[0.12] transition-colors">
                Lihat Website Publik &nearr;
            </a>
            <form action="{{ route('admin.logout') }}" method="POST">
                @csrf
                <button type="submit"
                        class="w-full px-3 py-2 rounded-xl text-xs font-semibold text-rose-300 bg-rose-950/40 border border-rose-500/30 hover:bg-rose-950/70 transition-colors cursor-pointer">
                    Keluar (Logout)
                </button>
            </form>
        </div>
    </aside>

    {{-- Main Content --}}
    <div class="flex-1 flex flex-col min-w-0">
        <header class="h-16 bg-apple-glassBase backdrop-blur-xl border-b border-apple-borderSubtle px-6 flex items-center justify-between">
            <h1 class="font-bold text-lg sm:text-xl text-palette-light tracking-tight">
                @yield('header', 'Dashboard')
            </h1>
            <div class="text-xs font-mono text-palette-silver">
                Admin: <strong class="text-palette-light">{{ auth()->user()->name ?? 'Raya' }}</strong>
            </div>
        </header>

        <main class="p-6 sm:p-8 space-y-6 flex-1">
            @if (session('success'))
                <div class="p-4 rounded-2xl border bg-emerald-950/40 border-emerald-500/40 text-emerald-200 text-sm font-medium flex items-center gap-2">
                    <span>✓</span>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if ($errors->any())
                <div class="p-4 rounded-2xl border bg-rose-950/40 border-rose-500/40 text-rose-200 text-sm space-y-1">
                    <div class="font-semibold">Mohon periksa kembali isian formulir:</div>
                    <ul class="list-disc list-inside text-xs space-y-0.5 pl-2">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

</body>
</html>
