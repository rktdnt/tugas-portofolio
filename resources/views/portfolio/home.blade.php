@extends('layouts.app')

@section('title', $pribadi->nama . ' — Portofolio Software Engineer')

@section('content')
    {{-- 1. SECTION: BERANDA / HERO --}}
    <section id="beranda" class="pt-6 sm:pt-10">
        <div class="space-y-6">
            <div class="flex flex-wrap items-center gap-2.5">
                <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-xs font-mono font-medium text-palette-light bg-white/[0.05] backdrop-blur-xl border border-apple-borderRim shadow-glass-sm">
                    <span class="w-2 h-2 rounded-full bg-palette-light animate-pulse shadow-[0_0_8px_#ffffff]"></span>
                    <span class="text-palette-silver">// available for opportunities &bull; {{ $pribadi->domisili }}</span>
                </div>

                @if ($cuaca !== null)
                    <div id="weather-banner" class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-xs font-mono font-medium text-emerald-200 bg-emerald-500/10 backdrop-blur-xl border border-emerald-400/25 shadow-glass-sm">
                        <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                        <span>Cuaca Jakarta saat ini: <strong class="text-white">{{ $cuaca['temperature'] }} &deg;C</strong>@if ($cuaca['wind_speed'] !== null) &bull; Angin {{ $cuaca['wind_speed'] }} km/j @endif</span>
                    </div>
                @else
                    <div id="weather-banner" class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-xs font-mono font-medium text-palette-silver bg-white/[0.04] backdrop-blur-xl border border-white/10 shadow-glass-sm">
                        <span class="w-2 h-2 rounded-full bg-palette-charcoal"></span>
                        <span>Cuaca Jakarta: Mode offline (data tidak tersedia)</span>
                    </div>
                @endif
            </div>

            <h1 class="text-3xl sm:text-5xl md:text-6xl font-extrabold tracking-tight text-palette-light leading-tight">
                {{ $pribadi->nama }}
            </h1>
            <p class="text-lg sm:text-xl md:text-2xl font-medium text-palette-silver font-mono">
                {{ $pribadi->tagline }}
            </p>

            <p class="text-sm sm:text-base md:text-lg text-palette-silver max-w-3xl leading-relaxed">
                {{ $pribadi->bio_ringkas }}
            </p>

            <div class="flex flex-wrap gap-2 pt-2">
                @foreach ($pribadi->badges ?? [] as $idx => $badge)
                    <span class="px-3.5 py-1.5 bg-white/[0.045] backdrop-blur-xl border border-white/[0.14] hover:border-white/40 hover:bg-white/[0.08] {{ $idx === 0 ? 'text-palette-light' : 'text-palette-silver' }} text-xs font-mono rounded-full transition-all shadow-glass-sm">
                        {{ $badge }}
                    </span>
                @endforeach
            </div>

            <div class="flex flex-wrap gap-3 sm:gap-4 pt-4">
                <a href="{{ route('projects.index') }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-full font-bold text-sm text-palette-dark bg-palette-light border border-white/60 hover:bg-[#e5e5e5] transition-all transform hover:-translate-y-0.5 shadow-palette-glow">
                    <span>Eksplorasi Proyek</span>
                    <span class="text-base font-bold">&rarr;</span>
                </a>

                <a href="{{ route('contact.create') }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-full font-semibold text-sm text-palette-light bg-white/[0.07] backdrop-blur-xl border border-apple-borderRim hover:bg-white/[0.12] hover:border-apple-borderBright transition-all transform hover:-translate-y-0.5 shadow-glass-sm">
                    <span>Hubungi Saya</span>
                </a>

                @if ($pribadi->github_url)
                    <a href="{{ $pribadi->github_url }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 px-6 py-3 rounded-full font-semibold text-sm text-palette-light bg-white/[0.07] backdrop-blur-xl border border-apple-borderRim hover:bg-white/[0.12] hover:border-apple-borderBright transition-all transform hover:-translate-y-0.5 shadow-glass-sm">
                        <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M12 0C5.37 0 0 5.37 0 12c0 5.31 3.435 9.795 8.205 11.385.6.105.825-.255.825-.57 0-.285-.015-1.23-.015-2.235-3.015.555-3.795-.735-4.035-1.41-.135-.345-.72-1.41-1.23-1.695-.42-.225-1.02-.78-.015-.795.945-.015 1.62.87 1.845 1.23 1.08 1.815 2.805 1.305 3.495.99.105-.78.42-1.305.765-1.605-2.67-.3-5.46-1.335-5.46-5.925 0-1.305.465-2.385 1.23-3.225-.12-.3-.54-1.53.12-3.18 0 0 1.005-.315 3.3 1.23.96-.27 1.98-.405 3-.405s2.04.135 3 .405c2.295-1.56 3.3-1.23 3.3-1.23.66 1.65.24 2.88.12 3.18.765.84 1.23 1.905 1.23 3.225 0 4.605-2.805 5.625-5.475 5.925.435.375.81 1.095.81 2.22 0 1.605-.015 2.895-.015 3.3 0 .315.225.69.825.57A12.02 12.02 0 0024 12c0-6.63-5.37-12-12-12z"/>
                        </svg>
                        <span>GitHub Profile</span>
                    </a>
                @endif
            </div>
        </div>
    </section>

    {{-- 2. SECTION: TENTANG SAYA --}}
    <section id="tentang" class="space-y-10">
        <div class="border-b border-apple-borderSubtle pb-4">
            <div class="text-xs font-mono text-palette-silver uppercase tracking-wider mb-1">// biodata &amp; profil</div>
            <h2 class="text-2xl sm:text-3xl font-bold text-palette-light tracking-tight">Tentang Saya</h2>
        </div>

        <article class="p-6 sm:p-8 bg-apple-glassBase backdrop-blur-2xl border border-apple-borderRim rounded-3xl shadow-glass-md flex flex-col md:flex-row items-center md:items-start gap-6 sm:gap-8 apple-glass-rim overflow-hidden">
            <figure class="shrink-0 text-center">
                <img
                    src="{{ asset($pribadi->avatar ?: 'avatar.png') }}"
                    alt="Foto Profil {{ $pribadi->nama }}"
                    class="w-32 h-32 sm:w-36 sm:h-36 rounded-full object-cover border-4 border-white/30 shadow-[0_0_28px_rgba(252,252,252,0.25),0_12px_24px_rgba(0,0,0,0.4)] mx-auto"
                    width="144"
                    height="144"
                />
                <figcaption class="mt-3 text-xs text-palette-silver font-mono">
                    @rktdnt &bull; Active Developer
                </figcaption>
            </figure>

            <div class="space-y-4 text-palette-silver text-sm sm:text-base leading-relaxed">
                <h3 class="text-xl font-bold text-palette-light">Profil Profesional</h3>
                @foreach ($pribadi->bio_lengkap ?? [] as $para)
                    <p>{{ $para }}</p>
                @endforeach
            </div>
        </article>

        {{-- Riwayat Pengalaman & Pendidikan --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="p-6 bg-apple-glassBase backdrop-blur-xl border border-apple-borderRim rounded-2xl shadow-glass-sm space-y-4 apple-glass-rim hover:border-apple-borderBright transition-all">
                <div class="text-xs font-mono text-palette-silver">// riwayat organisasi &amp; kerja</div>
                <h3 class="text-lg font-bold text-palette-light">Pengalaman</h3>

                <div class="space-y-6 border-l-2 border-white/10 pl-4 ml-1">
                    @foreach ($pengalaman as $idx => $exp)
                        <div class="relative">
                            <span class="absolute -left-[21px] top-1.5 w-2.5 h-2.5 rounded-full {{ $idx === 0 ? 'bg-palette-light shadow-[0_0_8px_#ffffff]' : 'bg-palette-silver shadow-[0_0_8px_#ababab]' }}"></span>
                            <h4 class="font-semibold text-palette-light text-sm sm:text-base">{{ $exp->posisi }}</h4>
                            <div class="text-xs text-palette-silver font-mono">{{ $exp->instansi }} &bull; {{ $exp->periode }}</div>
                            <p class="text-xs sm:text-sm text-palette-silver mt-1">{{ $exp->deskripsi }}</p>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="p-6 bg-apple-glassBase backdrop-blur-xl border border-apple-borderRim rounded-2xl shadow-glass-sm space-y-4 apple-glass-rim hover:border-apple-borderBright transition-all">
                <div class="text-xs font-mono text-palette-silver">// riwayat akademik</div>
                <h3 class="text-lg font-bold text-palette-light">Pendidikan</h3>

                <div class="space-y-6 border-l-2 border-white/10 pl-4 ml-1">
                    @foreach ($pendidikan as $idx => $edu)
                        <div class="relative">
                            <span class="absolute -left-[21px] top-1.5 w-2.5 h-2.5 rounded-full {{ $idx === 0 ? 'bg-palette-light shadow-[0_0_8px_#ffffff]' : 'bg-palette-silver shadow-[0_0_8px_#ababab]' }}"></span>
                            <h4 class="font-semibold text-palette-light text-sm sm:text-base">{{ $edu->jurusan }}</h4>
                            <div class="text-xs text-palette-silver font-mono">{{ $edu->instansi }} &bull; {{ $edu->periode }}</div>
                            <p class="text-xs sm:text-sm text-palette-silver mt-1">{{ $edu->deskripsi }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Keahlian Teknis & Metodologi --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="p-6 bg-apple-glassBase backdrop-blur-xl border border-apple-borderRim rounded-2xl shadow-glass-sm space-y-3 apple-glass-rim">
                <h3 class="text-base font-bold text-palette-light flex items-center gap-2">
                    <span class="text-palette-silver font-mono">//</span> Spesialisasi Teknologi
                </h3>
                <ul class="space-y-2.5 text-xs sm:text-sm text-palette-silver">
                    @foreach ($spesialisasi as $skill)
                        <li class="flex items-start gap-2">
                            <span class="text-palette-light font-bold">&check;</span>
                            <span><strong class="text-palette-light">{{ $skill->judul }}:</strong> {{ $skill->detail }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>

            <div class="p-6 bg-apple-glassBase backdrop-blur-xl border border-apple-borderRim rounded-2xl shadow-glass-sm space-y-3 apple-glass-rim">
                <h3 class="text-base font-bold text-palette-light flex items-center gap-2">
                    <span class="text-palette-silver font-mono">//</span> Metodologi Kerja
                </h3>
                <ol class="space-y-2 text-xs sm:text-sm text-palette-silver list-decimal list-inside leading-relaxed">
                    @foreach ($metodologi as $m)
                        <li><strong class="text-palette-light">{{ $m->judul }}:</strong> {{ $m->detail }}</li>
                    @endforeach
                </ol>
            </div>
        </div>
    </section>

    {{-- 3. SECTION: PROYEK --}}
    <section id="proyek" class="space-y-10">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between border-b border-apple-borderSubtle pb-4 gap-2">
            <div>
                <div class="text-xs font-mono text-palette-silver uppercase tracking-wider mb-1">// portofolio karya</div>
                <h2 class="text-2xl sm:text-3xl font-bold text-palette-light tracking-tight">Proyek Unggulan</h2>
            </div>
            <a href="{{ route('projects.index') }}" class="text-xs font-mono text-palette-silver hover:text-palette-light transition-colors inline-flex items-center gap-1">
                <span>Lihat Semua Proyek ({{ $portofolio->count() }})</span>
                <span>&rarr;</span>
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ($featured as $prj)
                <article class="bg-apple-glassBase backdrop-blur-2xl border border-apple-borderRim hover:border-apple-borderBright hover:bg-apple-glassHover rounded-3xl p-6 flex flex-col justify-between transition-all duration-300 hover:-translate-y-1.5 shadow-glass-md hover:shadow-glass-hover group apple-glass-rim overflow-hidden">
                    <div class="space-y-4">
                        <div class="h-36 rounded-2xl bg-gradient-to-br from-neutral-800/80 via-neutral-900/60 to-black/80 flex items-center justify-center border border-white/10 shadow-inner">
                            <span class="text-4xl font-extrabold text-palette-light font-mono tracking-wider group-hover:scale-110 transition-transform drop-shadow-[0_0_12px_rgba(252,252,252,0.4)]">
                                {{ $prj->singkatan ?: substr($prj->nama, 0, 3) }}
                            </span>
                        </div>

                        <div>
                            <div class="text-xs font-mono text-palette-silver mb-1">{{ $prj->meta ?: $prj->kategori }}</div>
                            <h3 class="text-lg font-bold text-palette-light group-hover:text-white transition-colors">
                                {{ $prj->nama }}
                            </h3>
                        </div>

                        <p class="text-xs sm:text-sm text-palette-silver leading-relaxed">
                            {{ $prj->deskripsi }}
                        </p>

                        <div class="flex flex-wrap gap-1.5 pt-1">
                            @foreach ($prj->teknologi ?? [] as $tIndex => $tech)
                                <span class="px-2.5 py-0.5 bg-white/[0.06] {{ $tIndex === 0 ? 'text-palette-light' : 'text-palette-silver' }} text-[11px] rounded-full border border-white/10">
                                    {{ $tech }}
                                </span>
                            @endforeach
                        </div>
                    </div>

                    <div class="pt-6 mt-4 border-t border-white/10">
                        @if ($prj->link_url)
                            <a href="{{ $prj->link_url }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 text-xs font-semibold text-palette-light hover:underline transition-colors">
                                <span>{{ $prj->link_text ?: 'Buka Tautan' }}</span>
                                <span>&rarr;</span>
                            </a>
                        @else
                            <span class="text-xs font-mono text-palette-silver">{{ $prj->link_text ?: 'Internal Archive' }}</span>
                        @endif
                    </div>
                </article>
            @endforeach
        </div>

        {{-- Matriks Spesifikasi Proyek --}}
        <div class="space-y-4 pt-4">
            <h3 class="text-lg font-bold text-palette-light">Matriks Spesifikasi &amp; Status Proyek</h3>
            <p class="text-xs sm:text-sm text-palette-silver">
                Tabel perbandingan teknis seluruh proyek yang tersimpan di basis data:
            </p>

            <div class="overflow-x-auto rounded-2xl border border-apple-borderRim bg-apple-glassBase backdrop-blur-2xl shadow-glass-md apple-glass-rim">
                <table class="w-full text-left text-xs sm:text-sm min-w-[600px]">
                    <thead class="bg-white/[0.06] border-b border-white/[0.12] text-palette-light font-mono">
                        <tr>
                            <th class="p-4 text-center w-12">No</th>
                            <th class="p-4">Nama Proyek</th>
                            <th class="p-4">Kategori</th>
                            <th class="p-4">Teknologi Kunci</th>
                            <th class="p-4">Peran</th>
                            <th class="p-4">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/[0.06] text-palette-silver">
                        @foreach ($portofolio as $idx => $item)
                            <tr class="hover:bg-white/[0.04] transition-colors">
                                <td class="p-4 text-center font-bold text-palette-light">{{ $idx + 1 }}</td>
                                <td class="p-4 font-semibold text-palette-light">{{ $item->nama }}</td>
                                <td class="p-4">{{ $item->kategori }}</td>
                                <td class="p-4">{{ implode(', ', $item->teknologi ?? []) }}</td>
                                <td class="p-4">{{ $item->peran }}</td>
                                <td class="p-4">
                                    <span class="inline-block px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-white/[0.08] text-palette-light border border-white/20">
                                        {{ $item->status ?: 'Aktif' }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    {{-- 4. SECTION: KONTAK --}}
    <section id="kontak" class="space-y-10">
        <div class="border-b border-apple-borderSubtle pb-4">
            <div class="text-xs font-mono text-palette-silver uppercase tracking-wider mb-1">// komunikasi langsung</div>
            <h2 class="text-2xl sm:text-3xl font-bold text-palette-light tracking-tight">Hubungi Saya</h2>
        </div>

        @if (session('contact_success'))
            <div class="p-4 rounded-2xl border bg-emerald-950/40 border-emerald-500/40 text-emerald-200 backdrop-blur-xl shadow-glass-sm flex items-center gap-3">
                <span class="text-lg">✓</span>
                <p class="text-sm font-medium">{{ session('contact_success') }}</p>
            </div>
        @endif

        @if ($errors->any())
            <div class="p-4 rounded-2xl border bg-rose-950/40 border-rose-500/40 text-rose-200 backdrop-blur-xl shadow-glass-sm space-y-1">
                <div class="flex items-center gap-2 font-semibold text-sm">
                    <span>⚠</span>
                    <span>Mohon periksa kembali isian formulir:</span>
                </div>
                <ul class="list-disc list-inside text-xs space-y-0.5 pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            <aside class="lg:col-span-5 space-y-6 p-6 sm:p-8 bg-apple-glassBase backdrop-blur-2xl border border-apple-borderRim rounded-3xl shadow-glass-md apple-glass-rim">
                <div>
                    <h3 class="text-lg font-bold text-palette-light">Saluran Komunikasi</h3>
                    <p class="text-xs sm:text-sm text-palette-silver mt-1">
                        Terbuka untuk diskusi proyek rekayasa backend, kontribusi open source, atau peluang kerja sama lainnya.
                    </p>
                </div>

                <ul class="space-y-4 text-xs sm:text-sm">
                    <li class="flex items-center gap-3 p-3.5 bg-white/[0.04] backdrop-blur-md border border-white/[0.1] rounded-2xl hover:bg-white/[0.07] transition-all">
                        <span class="text-palette-light text-base font-mono">&commat;</span>
                        <div>
                            <span class="text-palette-charcoal text-xs block">Email Resmi:</span>
                            <a href="mailto:{{ $pribadi->email }}" class="text-palette-light hover:underline font-medium break-all transition-colors">
                                {{ $pribadi->email }}
                            </a>
                        </div>
                    </li>

                    @if ($pribadi->github_url)
                        <li class="flex items-center gap-3 p-3.5 bg-white/[0.04] backdrop-blur-md border border-white/[0.1] rounded-2xl hover:bg-white/[0.07] transition-all">
                            <span class="text-palette-light text-base font-mono">&num;</span>
                            <div>
                                <span class="text-palette-charcoal text-xs block">Profil GitHub:</span>
                                <a href="{{ $pribadi->github_url }}" target="_blank" rel="noopener noreferrer" class="text-palette-light hover:underline font-medium transition-colors">
                                    {{ str_replace('https://', '', $pribadi->github_url) }}
                                </a>
                            </div>
                        </li>
                    @endif

                    @if ($pribadi->linkedin_url)
                        <li class="flex items-center gap-3 p-3.5 bg-white/[0.04] backdrop-blur-md border border-white/[0.1] rounded-2xl hover:bg-white/[0.07] transition-all">
                            <span class="text-palette-light text-base font-mono">&infin;</span>
                            <div>
                                <span class="text-palette-charcoal text-xs block">LinkedIn:</span>
                                <a href="{{ $pribadi->linkedin_url }}" target="_blank" rel="noopener noreferrer" class="text-palette-light hover:underline font-medium transition-colors">
                                    {{ str_replace('https://linkedin.com/', '', $pribadi->linkedin_url) }}
                                </a>
                            </div>
                        </li>
                    @endif

                    @if ($pribadi->website_url)
                        <li class="flex items-center gap-3 p-3.5 bg-white/[0.04] backdrop-blur-md border border-white/[0.1] rounded-2xl hover:bg-white/[0.07] transition-all">
                            <span class="text-palette-light text-base font-mono">&bull;</span>
                            <div>
                                <span class="text-palette-charcoal text-xs block">Website Portofolio:</span>
                                <a href="{{ $pribadi->website_url }}" target="_blank" rel="noopener noreferrer" class="text-palette-light hover:underline font-medium transition-colors">
                                    {{ $pribadi->website_url }}
                                </a>
                            </div>
                        </li>
                    @endif
                </ul>

                <div class="p-3.5 bg-white/[0.05] border border-white/15 rounded-2xl text-xs text-palette-silver">
                    <strong class="text-palette-light">● Status:</strong> {{ $pribadi->status_kerja }}
                </div>
            </aside>

            <div class="lg:col-span-7 p-6 sm:p-8 bg-apple-glassBase backdrop-blur-2xl border border-apple-borderRim rounded-3xl shadow-glass-md apple-glass-rim">
                <form action="{{ route('contact.store') }}" method="POST" class="space-y-6">
                    @csrf
                    <input type="hidden" name="source" value="home" />

                    <fieldset class="border border-white/[0.12] bg-white/[0.02] rounded-2xl p-4 sm:p-6 space-y-4">
                        <legend class="text-xs font-mono font-semibold text-palette-light px-3 py-0.5 bg-white/10 border border-white/20 rounded-full uppercase tracking-wider">
                            1. Identitas Pengirim
                        </legend>

                        <div>
                            <label for="nama" class="block text-xs sm:text-sm font-medium text-palette-light mb-1.5">
                                Nama Lengkap <span class="text-palette-silver">*</span>
                            </label>
                            <input
                                type="text"
                                id="nama"
                                name="nama"
                                value="{{ old('nama') }}"
                                required
                                placeholder="Contoh: Budi Pratama"
                                class="w-full px-4 py-3 bg-white/[0.04] backdrop-blur-md border border-apple-borderRim rounded-xl text-palette-light text-sm focus:outline-none focus:border-palette-light focus:ring-2 focus:ring-white/20 shadow-[inset_0_1px_2px_rgba(0,0,0,0.3)] transition-all placeholder:text-palette-charcoal"
                            />
                        </div>

                        <div>
                            <label for="email" class="block text-xs sm:text-sm font-medium text-palette-light mb-1.5">
                                Alamat Email <span class="text-palette-silver">*</span>
                            </label>
                            <input
                                type="email"
                                id="email"
                                name="email"
                                value="{{ old('email') }}"
                                required
                                placeholder="Contoh: nama@domain.com"
                                class="w-full px-4 py-3 bg-white/[0.04] backdrop-blur-md border border-apple-borderRim rounded-xl text-palette-light text-sm focus:outline-none focus:border-palette-light focus:ring-2 focus:ring-white/20 shadow-[inset_0_1px_2px_rgba(0,0,0,0.3)] transition-all placeholder:text-palette-charcoal"
                            />
                        </div>

                        <div>
                            <label for="telepon" class="block text-xs sm:text-sm font-medium text-palette-light mb-1.5">
                                Nomor WhatsApp / Telepon (Opsional)
                            </label>
                            <input
                                type="tel"
                                id="telepon"
                                name="telepon"
                                value="{{ old('telepon') }}"
                                placeholder="+62 812-xxxx-xxxx"
                                class="w-full px-4 py-3 bg-white/[0.04] backdrop-blur-md border border-apple-borderRim rounded-xl text-palette-light text-sm focus:outline-none focus:border-palette-light focus:ring-2 focus:ring-white/20 shadow-[inset_0_1px_2px_rgba(0,0,0,0.3)] transition-all placeholder:text-palette-charcoal"
                            />
                        </div>
                    </fieldset>

                    <fieldset class="border border-white/[0.12] bg-white/[0.02] rounded-2xl p-4 sm:p-6 space-y-4">
                        <legend class="text-xs font-mono font-semibold text-palette-light px-3 py-0.5 bg-white/10 border border-white/20 rounded-full uppercase tracking-wider">
                            2. Detail Pesan
                        </legend>

                        <div>
                            <span class="block text-xs sm:text-sm font-medium text-palette-light mb-2">
                                Kategori Keperluan <span class="text-palette-silver">*</span>
                            </span>
                            <div class="space-y-2 text-xs sm:text-sm text-palette-silver">
                                <label class="flex items-center gap-2.5 cursor-pointer">
                                    <input type="radio" name="kategori" value="proyek" @checked(old('kategori', 'proyek') === 'proyek') class="accent-white w-4 h-4 cursor-pointer" />
                                    <span>Kolaborasi Proyek Baru</span>
                                </label>
                                <label class="flex items-center gap-2.5 cursor-pointer">
                                    <input type="radio" name="kategori" value="karir" @checked(old('kategori') === 'karir') class="accent-white w-4 h-4 cursor-pointer" />
                                    <span>Tawaran Pekerjaan / Internship</span>
                                </label>
                                <label class="flex items-center gap-2.5 cursor-pointer">
                                    <input type="radio" name="kategori" value="diskusi" @checked(old('kategori') === 'diskusi') class="accent-white w-4 h-4 cursor-pointer" />
                                    <span>Diskusi Teknis &amp; Pertanyaan Umum</span>
                                </label>
                            </div>
                        </div>

                        <div>
                            <label for="layanan" class="block text-xs sm:text-sm font-medium text-palette-light mb-1.5">
                                Bidang Terkait
                            </label>
                            <select id="layanan" name="layanan" class="w-full px-4 py-3 bg-[#191919] border border-apple-borderRim rounded-xl text-palette-light text-sm focus:outline-none focus:border-palette-light focus:ring-2 focus:ring-white/20 shadow-[inset_0_1px_2px_rgba(0,0,0,0.3)] transition-all">
                                <option value="backend" @selected(old('layanan', 'backend') === 'backend') class="bg-[#191919] text-palette-light">Backend &amp; REST API Development</option>
                                <option value="database" @selected(old('layanan') === 'database') class="bg-[#191919] text-palette-light">Database Architecture &amp; Optimization</option>
                                <option value="aosp" @selected(old('layanan') === 'aosp') class="bg-[#191919] text-palette-light">Android / AOSP Custom ROM</option>
                                <option value="web" @selected(old('layanan') === 'web') class="bg-[#191919] text-palette-light">Fullstack Web App (Next.js / React)</option>
                                <option value="lainnya" @selected(old('layanan') === 'lainnya') class="bg-[#191919] text-palette-light">Lainnya</option>
                            </select>
                        </div>

                        <div>
                            <label for="pesan" class="block text-xs sm:text-sm font-medium text-palette-light mb-1.5">
                                Isi Pesan <span class="text-palette-silver">*</span>
                            </label>
                            <textarea
                                id="pesan"
                                name="pesan"
                                rows="4"
                                required
                                placeholder="Ceritakan detail proyek atau pertanyaan Anda di sini..."
                                class="w-full px-4 py-3 bg-white/[0.04] backdrop-blur-md border border-apple-borderRim rounded-xl text-palette-light text-sm focus:outline-none focus:border-palette-light focus:ring-2 focus:ring-white/20 shadow-[inset_0_1px_2px_rgba(0,0,0,0.3)] transition-all placeholder:text-palette-charcoal"
                            >{{ old('pesan') }}</textarea>
                        </div>

                        <div class="pt-1">
                            <label class="flex items-start gap-2.5 cursor-pointer text-xs text-palette-silver">
                                <input type="checkbox" name="persetujuan" value="1" required checked class="accent-white w-4 h-4 mt-0.5 cursor-pointer" />
                                <span>Saya menyetujui data formulir ini digunakan untuk keperluan komunikasi balasan.</span>
                            </label>
                        </div>
                    </fieldset>

                    <div class="flex flex-col sm:flex-row gap-3">
                        <button
                            type="submit"
                            class="flex-1 py-3 px-6 rounded-full font-bold text-sm text-palette-dark bg-palette-light border border-white/60 hover:bg-[#e5e5e5] transition-all flex items-center justify-center gap-2 shadow-palette-glow transform hover:-translate-y-0.5 cursor-pointer"
                        >
                            <span>Kirim Pesan Sekarang</span>
                            <span class="font-bold">&rarr;</span>
                        </button>
                        <button
                            type="reset"
                            class="py-3 px-6 rounded-full font-semibold text-sm text-palette-light bg-white/[0.07] backdrop-blur-md border border-apple-borderRim hover:bg-white/[0.12] transition-all transform hover:-translate-y-0.5 cursor-pointer"
                        >
                            Reset Isian
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </section>
@endsection
