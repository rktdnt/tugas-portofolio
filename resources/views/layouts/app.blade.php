<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>@yield('title', $pribadi->nama . ' — Portofolio Software Engineer')</title>
    <meta name="description" content="@yield('description', 'Portofolio resmi ' . $pribadi->nama . ' - ' . $pribadi->tagline)" />

    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="bg-apple-canvas text-palette-silver font-sans antialiased min-h-screen relative selection:bg-white/20 selection:text-white">

    {{-- Ambient Liquid Background Layer --}}
    <div class="fixed inset-0 pointer-events-none -z-10 overflow-hidden bg-[#121212]" aria-hidden="true">
        <div class="animate-liquid-1 absolute -top-[10%] left-[10%] w-[540px] h-[540px] rounded-full bg-[radial-gradient(circle,rgba(252,252,252,0.12)_0%,rgba(252,252,252,0.02)_70%,transparent_100%)] blur-[95px] mix-blend-screen will-change-transform"></div>
        <div class="animate-liquid-2 absolute top-[24%] right-[4%] w-[500px] h-[500px] rounded-full bg-[radial-gradient(circle,rgba(171,171,171,0.10)_0%,rgba(171,171,171,0.02)_70%,transparent_100%)] blur-[95px] mix-blend-screen will-change-transform"></div>
        <div class="animate-liquid-3 absolute top-[58%] right-[18%] w-[460px] h-[460px] rounded-full bg-[radial-gradient(circle,rgba(82,82,82,0.16)_0%,rgba(82,82,82,0.02)_70%,transparent_100%)] blur-[95px] mix-blend-screen will-change-transform"></div>
        <div class="animate-liquid-4 absolute bottom-[6%] left-[6%] w-[560px] h-[560px] rounded-full bg-[radial-gradient(circle,rgba(220,220,220,0.09)_0%,rgba(220,220,220,0.01)_70%,transparent_100%)] blur-[95px] mix-blend-screen will-change-transform"></div>
    </div>

    {{-- Header & Floating VisionOS Glass Dock --}}
    <header class="sticky top-4 z-50 px-4 sm:px-6 lg:px-8 max-w-6xl mx-auto">
        <div class="backdrop-blur-2xl bg-apple-dock/80 border border-apple-borderRim rounded-full px-4 sm:px-6 py-2.5 shadow-glass-md flex items-center justify-between transition-all">
            <a href="{{ route('home') }}#beranda" class="flex items-center gap-2 group">
                <span class="font-bold text-sm sm:text-base tracking-tight text-palette-light group-hover:text-white transition-colors">
                    {{ $pribadi->nama }}
                </span>
                <span class="text-xs text-palette-charcoal font-mono hidden sm:inline">/ portofolio</span>
            </a>

            <nav class="flex items-center gap-1 p-1 bg-white/[0.06] border border-white/[0.08] rounded-full text-xs sm:text-sm backdrop-blur-md">
                <a href="{{ route('home') }}#beranda"
                   class="px-2.5 sm:px-4 py-1.5 rounded-full font-medium transition-all {{ request()->routeIs('home') ? 'text-palette-light bg-white/[0.12]' : 'text-palette-silver hover:text-palette-light hover:bg-white/[0.12]' }}">
                    Beranda
                </a>
                <a href="{{ route('home') }}#tentang"
                   class="px-2.5 sm:px-4 py-1.5 rounded-full font-medium text-palette-silver hover:text-palette-light hover:bg-white/[0.12] transition-all hidden sm:inline-block">
                    Tentang
                </a>
                <a href="{{ route('projects.index') }}"
                   class="px-2.5 sm:px-4 py-1.5 rounded-full font-medium transition-all {{ request()->routeIs('projects.*') ? 'text-palette-light bg-white/[0.12]' : 'text-palette-silver hover:text-palette-light hover:bg-white/[0.12]' }}">
                    Proyek
                </a>
                <a href="{{ route('api.explorer') }}"
                   class="px-2.5 sm:px-4 py-1.5 rounded-full font-medium transition-all {{ request()->routeIs('api.explorer') ? 'text-palette-light bg-white/[0.12]' : 'text-palette-silver hover:text-palette-light hover:bg-white/[0.12]' }}">
                    API
                </a>
                <a href="{{ route('contact.create') }}"
                   class="px-2.5 sm:px-4 py-1.5 rounded-full font-medium transition-all {{ request()->routeIs('contact.*') ? 'text-palette-light bg-white/[0.12]' : 'text-palette-silver hover:text-palette-light hover:bg-white/[0.12]' }}">
                    Kontak
                </a>
            </nav>
        </div>
    </header>

    {{-- Main Content --}}
    <main class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12 space-y-20 sm:space-y-28">
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="border-t border-apple-borderSubtle mt-24 py-8 bg-apple-canvas/80 backdrop-blur-xl">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-palette-silver">
            <div class="text-center sm:text-left">
                &copy; {{ date('Y') }} <strong class="text-palette-light">{{ $pribadi->nama }}</strong>. All rights reserved.
            </div>
            <div class="text-center sm:text-right font-mono text-[11px] text-palette-charcoal">
                Framework: <span class="text-palette-light">Laravel {{ app()->version() }}</span> &bull; Theme: <span class="text-palette-light">Apple Liquid Glass</span> &times; <span class="text-palette-silver">Android Monet Monochrome</span> &bull; <a href="{{ route('admin.dashboard') }}" class="text-palette-silver hover:text-palette-light underline">Control Panel</a>
            </div>
        </div>
    </footer>

</body>
</html>
