@extends('layouts.app')

@section('title', $pribadi->nama . ' — Kontak & Formulir')

@section('content')
    {{-- Section Pengantar --}}
    <section class="pt-6 sm:pt-10 space-y-4">
        <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-xs font-mono font-medium text-palette-light bg-white/[0.05] backdrop-blur-xl border border-apple-borderRim shadow-glass-sm">
            // komunikasi langsung
        </div>
        <h1 class="text-3xl sm:text-5xl font-extrabold tracking-tight text-palette-light leading-tight">
            Hubungi Saya
        </h1>
        <p class="text-sm sm:text-base md:text-lg text-palette-silver max-w-3xl leading-relaxed">
            Punya ide proyek, tawaran kerja sama backend/AOSP, atau sekadar ingin menyapa? Silakan lengkapi formulir di bawah ini. Pesan Anda akan langsung tersimpan ke basis data kami.
        </p>
    </section>

    @if (session('contact_success'))
        <div class="p-4 rounded-2xl border bg-emerald-950/40 border-emerald-500/40 text-emerald-200 backdrop-blur-xl shadow-glass-sm flex items-center gap-3">
            <span class="text-lg font-bold">✓</span>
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

    {{-- Layout 2 Kolom: Informasi Kontak & Formulir --}}
    <section class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        <aside class="lg:col-span-5 space-y-6 p-6 sm:p-8 bg-apple-glassBase backdrop-blur-2xl border border-apple-borderRim rounded-3xl shadow-glass-md apple-glass-rim">
            <div>
                <div class="text-xs font-mono text-palette-silver uppercase tracking-wider mb-1">// saluran resmi</div>
                <h2 class="text-xl font-bold text-palette-light mb-2">Informasi Kontak</h2>
                <p class="text-xs sm:text-sm text-palette-silver">
                    Respons aktif biasanya diberikan dalam waktu 1x24 jam kerja.
                </p>
            </div>

            <div class="flex items-center gap-4 p-4 bg-white/[0.03] rounded-2xl border border-white/10">
                <img
                    src="{{ asset($pribadi->avatar ?: 'avatar.png') }}"
                    alt="Avatar {{ $pribadi->nama }}"
                    width="60"
                    height="60"
                    class="w-14 h-14 rounded-full border-2 border-white/20 object-cover"
                />
                <div>
                    <strong class="text-palette-light text-sm block">{{ $pribadi->nama }}</strong>
                    <span class="text-palette-silver text-xs">{{ $pribadi->domisili }}</span>
                </div>
            </div>

            <div class="space-y-3">
                <h3 class="text-xs font-bold text-palette-light uppercase tracking-wider">Detail Saluran:</h3>
                <ul class="space-y-3 text-xs sm:text-sm">
                    <li class="flex gap-3">
                        <span class="text-palette-silver w-20 shrink-0">Email:</span>
                        <a href="mailto:{{ $pribadi->email }}" class="text-palette-light underline break-all hover:text-white transition-colors">
                            {{ $pribadi->email }}
                        </a>
                    </li>
                    @if ($pribadi->github_url)
                        <li class="flex gap-3">
                            <span class="text-palette-silver w-20 shrink-0">GitHub:</span>
                            <a href="{{ $pribadi->github_url }}" target="_blank" rel="noopener noreferrer" class="text-palette-light underline hover:text-white transition-colors">
                                {{ str_replace('https://', '', $pribadi->github_url) }}
                            </a>
                        </li>
                    @endif
                    @if ($pribadi->linkedin_url)
                        <li class="flex gap-3">
                            <span class="text-palette-silver w-20 shrink-0">LinkedIn:</span>
                            <a href="{{ $pribadi->linkedin_url }}" target="_blank" rel="noopener noreferrer" class="text-palette-light underline hover:text-white transition-colors">
                                {{ str_replace('https://linkedin.com/', '', $pribadi->linkedin_url) }}
                            </a>
                        </li>
                    @endif
                    @if ($pribadi->website_url)
                        <li class="flex gap-3">
                            <span class="text-palette-silver w-20 shrink-0">Situs:</span>
                            <a href="{{ $pribadi->website_url }}" target="_blank" rel="noopener noreferrer" class="text-palette-light underline hover:text-white transition-colors">
                                {{ $pribadi->website_url }}
                            </a>
                        </li>
                    @endif
                </ul>
            </div>

            <div class="p-4 bg-white/[0.05] border border-white/15 rounded-2xl">
                <span class="text-palette-light text-xs font-semibold block mb-1">● Status Kerja:</span>
                <p class="text-palette-silver text-xs">{{ $pribadi->status_kerja }}</p>
            </div>
        </aside>

        <article class="lg:col-span-7 p-6 sm:p-8 bg-apple-glassBase backdrop-blur-2xl border border-apple-borderRim rounded-3xl shadow-glass-md apple-glass-rim">
            <div class="text-xs font-mono text-palette-silver uppercase tracking-wider mb-1">// kirim pesan langsung</div>
            <h2 class="text-xl font-bold text-palette-light mb-6">Formulir Pesan</h2>

            <form id="contact-form" method="POST" action="{{ route('contact.store') }}" class="space-y-6">
                @csrf
                <input type="hidden" name="source" value="contact" />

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
                            placeholder="Contoh: Budi Pratama"
                            required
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
                            placeholder="Contoh: nama@domain.com"
                            required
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

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-1">
                        <div>
                            <label for="provinsi" class="block text-xs sm:text-sm font-medium text-palette-light mb-1.5">
                                Provinsi (API Wilayah Indonesia)
                            </label>
                            <select
                                id="provinsi"
                                name="provinsi"
                                class="w-full px-4 py-3 bg-[#191919] border border-apple-borderRim rounded-xl text-palette-light text-sm focus:outline-none focus:border-palette-light focus:ring-2 focus:ring-white/20 shadow-[inset_0_1px_2px_rgba(0,0,0,0.3)] transition-all"
                            >
                                <option value="" class="bg-[#191919] text-palette-silver">
                                    {{ count($provinsi) > 0 ? 'Pilih provinsi' : 'Data provinsi tidak tersedia (offline)' }}
                                </option>
                                @foreach ($provinsi as $p)
                                    <option value="{{ $p['id'] }}" @selected(old('provinsi') == $p['id']) class="bg-[#191919] text-palette-light">
                                        {{ $p['name'] }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="kota" class="block text-xs sm:text-sm font-medium text-palette-light mb-1.5">
                                Kota / Kabupaten
                            </label>
                            <select
                                id="kota"
                                name="kota"
                                class="w-full px-4 py-3 bg-[#191919] border border-apple-borderRim rounded-xl text-palette-light text-sm focus:outline-none focus:border-palette-light focus:ring-2 focus:ring-white/20 shadow-[inset_0_1px_2px_rgba(0,0,0,0.3)] transition-all"
                            >
                                <option value="" class="bg-[#191919] text-palette-silver">Pilih kota / kabupaten</option>
                            </select>
                        </div>
                    </div>
                </fieldset>

                <fieldset class="border border-white/[0.12] bg-white/[0.02] rounded-2xl p-4 sm:p-6 space-y-4">
                    <legend class="text-xs font-mono font-semibold text-palette-light px-3 py-0.5 bg-white/10 border border-white/20 rounded-full uppercase tracking-wider">
                        2. Keperluan &amp; Pesan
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
                        <label for="layanan" class="block text-xs sm:text-sm font-medium text-palette-light mb-1.5">Bidang Terkait</label>
                        <select id="layanan" name="layanan" class="w-full px-4 py-3 bg-[#191919] border border-apple-borderRim rounded-xl text-palette-light text-sm focus:outline-none focus:border-palette-light focus:ring-2 focus:ring-white/20 shadow-[inset_0_1px_2px_rgba(0,0,0,0.3)] transition-all">
                            <option value="backend" @selected(old('layanan', 'backend') === 'backend') class="bg-[#191919] text-palette-light">Backend &amp; API Development</option>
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
                            rows="5"
                            placeholder="Tuliskan gambaran proyek atau pertanyaan Anda di sini..."
                            required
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
        </article>
    </section>

    <script>
        document.getElementById('provinsi')?.addEventListener('change', async function () {
            const kotaSelect = document.getElementById('kota');
            if (!kotaSelect) return;

            const provinceId = this.value;
            if (!provinceId) {
                kotaSelect.innerHTML = '<option value="" class="bg-[#191919] text-palette-silver">Pilih kota / kabupaten</option>';
                return;
            }

            kotaSelect.innerHTML = '<option value="" class="bg-[#191919] text-palette-silver">Memuat daftar kota...</option>';

            try {
                const res = await fetch('/wilayah/kota/' + encodeURIComponent(provinceId));
                const data = await res.json();
                kotaSelect.innerHTML = '<option value="" class="bg-[#191919] text-palette-silver">Pilih kota / kabupaten</option>';
                if (Array.isArray(data)) {
                    data.forEach((k) => {
                        const opt = document.createElement('option');
                        opt.value = k.id;
                        opt.textContent = k.name;
                        opt.className = 'bg-[#191919] text-palette-light';
                        kotaSelect.appendChild(opt);
                    });
                }
            } catch (e) {
                kotaSelect.innerHTML = '<option value="" class="bg-[#191919] text-palette-silver">Gagal memuat kota</option>';
            }
        });
    </script>
@endsection
