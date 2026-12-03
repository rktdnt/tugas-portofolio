@extends('layouts.app')

@section('title', $pribadi->nama . ' — Proyek & Riwayat')

@section('content')
    {{-- Section 1: Pengantar --}}
    <section class="pt-6 sm:pt-10 space-y-4">
        <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-xs font-mono font-medium text-palette-light bg-white/[0.05] backdrop-blur-xl border border-apple-borderRim shadow-glass-sm">
            // portofolio karya
        </div>
        <h1 class="text-3xl sm:text-5xl font-extrabold tracking-tight text-palette-light leading-tight">
            Proyek &amp; Pengalaman Kerja
        </h1>
        <p class="text-sm sm:text-base md:text-lg text-palette-silver max-w-3xl leading-relaxed">
            Dokumentasi komprehensif seluruh inisiatif perangkat lunak, kontribusi proyek sumber terbuka (open source), serta riwayat rekayasa sistem.
        </p>
    </section>

    {{-- Section 2: Matriks Spesifikasi Proyek --}}
    <section id="table-section" class="space-y-4">
        <div class="border-b border-apple-borderSubtle pb-4">
            <div class="text-xs font-mono text-palette-silver uppercase tracking-wider mb-1">// tabel data proyek</div>
            <h2 class="text-2xl sm:text-3xl font-bold text-palette-light tracking-tight">Matriks Spesifikasi Proyek</h2>
        </div>
        <p class="text-xs sm:text-sm text-palette-silver">
            Tabel di bawah merangkum detail teknologi, peranan, dan status operasional dari setiap repositori:
        </p>

        <div class="overflow-x-auto rounded-2xl border border-apple-borderRim bg-apple-glassBase backdrop-blur-2xl shadow-glass-md apple-glass-rim">
            <table class="w-full text-left text-xs sm:text-sm min-w-[680px]">
                <thead class="bg-white/[0.06] border-b border-white/[0.12] text-palette-light font-mono">
                    <tr>
                        <th class="p-4 text-center w-12">No</th>
                        <th class="p-4">Nama Proyek</th>
                        <th class="p-4">Kategori</th>
                        <th class="p-4">Tech Stack</th>
                        <th class="p-4">Peran</th>
                        <th class="p-4">Status</th>
                        <th class="p-4">Aksi / Link</th>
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
                                <span class="inline-block px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-white/[0.08] border border-white/20 {{ $item->isActiveStatus() ? 'text-palette-light' : 'text-palette-silver' }}">
                                    {{ $item->status ?: 'Aktif' }}
                                </span>
                            </td>
                            <td class="p-4">
                                @if ($item->link_url)
                                    <a href="{{ $item->link_url }}" target="_blank" rel="noopener noreferrer" class="text-palette-light underline hover:text-white transition-colors">
                                        {{ $item->link_text ?: 'Lihat Repo →' }}
                                    </a>
                                @else
                                    <span class="text-palette-silver">{{ $item->link_text ?: '-' }}</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>

    {{-- Section 3: Highlight Fitur Unggulan --}}
    <section id="detail-proyek" class="space-y-6">
        <div class="border-b border-apple-borderSubtle pb-4">
            <div class="text-xs font-mono text-palette-silver uppercase tracking-wider mb-1">// rincian fitur</div>
            <h2 class="text-2xl sm:text-3xl font-bold text-palette-light tracking-tight">Highlight Fitur Unggulan</h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @foreach ($portofolio as $project)
                @if (! empty($project->fitur_kunci))
                    <article class="bg-apple-glassBase backdrop-blur-2xl border border-apple-borderRim hover:border-apple-borderBright hover:bg-apple-glassHover rounded-3xl p-6 sm:p-7 flex flex-col gap-4 transition-all duration-300 hover:-translate-y-1 shadow-glass-md hover:shadow-glass-hover apple-glass-rim">
                        <div class="flex items-center justify-between gap-2">
                            <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold bg-white/[0.08] border border-white/20 {{ $project->isActiveStatus() ? 'text-palette-light' : 'text-palette-silver' }}">
                                {{ $project->kategori }}
                            </span>
                            <span class="text-xs text-palette-silver font-mono">{{ $project->tahun ?: '2026' }}</span>
                        </div>

                        <h3 class="text-lg font-bold text-palette-light">{{ $project->nama }}</h3>
                        <p class="text-xs sm:text-sm text-palette-silver leading-relaxed">
                            {{ $project->deskripsi }}
                        </p>

                        <div class="space-y-2">
                            <strong class="text-xs text-palette-light uppercase tracking-wider block">Fitur Kunci:</strong>
                            <ul class="list-disc list-inside text-xs sm:text-sm text-palette-silver space-y-1.5 leading-relaxed">
                                @foreach ($project->fitur_kunci as $fitur)
                                    <li>{{ $fitur }}</li>
                                @endforeach
                            </ul>
                        </div>

                        @if ($project->link_url)
                            <div class="mt-auto pt-4">
                                <a href="{{ $project->link_url }}" target="_blank" rel="noopener noreferrer" class="w-full inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-full font-semibold text-xs sm:text-sm text-palette-light bg-white/[0.07] backdrop-blur-xl border border-apple-borderRim hover:bg-white/[0.12] hover:border-apple-borderBright transition-all shadow-glass-sm">
                                    <span>{{ $project->link_text ?: 'Kunjungi Repositori' }}</span>
                                    <span>&rarr;</span>
                                </a>
                            </div>
                        @endif
                    </article>
                @endif
            @endforeach
        </div>
    </section>

    {{-- Section 4: Call to Action --}}
    <section class="text-center px-6 py-12 bg-apple-glassBase backdrop-blur-2xl rounded-3xl border border-apple-borderRim shadow-glass-md apple-glass-rim space-y-4">
        <h2 class="text-xl sm:text-2xl font-bold text-palette-light">Ingin Mendiskusikan Proyek Baru?</h2>
        <p class="text-xs sm:text-sm text-palette-silver max-w-xl mx-auto leading-relaxed">
            Silakan kirimkan pesan, pertanyaan, atau tawaran kerja sama melalui formulir kontak kami.
        </p>
        <div class="pt-2">
            <a href="{{ route('contact.create') }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-full font-bold text-sm text-palette-dark bg-palette-light border border-white/60 hover:bg-[#e5e5e5] transition-all transform hover:-translate-y-0.5 shadow-palette-glow">
                <span>Menuju Formulir Kontak &rarr;</span>
            </a>
        </div>
    </section>
@endsection
