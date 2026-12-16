@extends('layouts.app')

@section('title', 'API Explorer — ' . $pribadi->nama)
@section('description', 'Antarmuka interaktif untuk menguji implementasi REST API portofolio Laravel.')

@section('content')
<section class="space-y-8">
    <div class="backdrop-blur-2xl bg-white/[0.04] border border-white/[0.10] rounded-3xl p-6 sm:p-8 shadow-glass-md">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div class="space-y-2">
                <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-mono bg-white/[0.08] border border-white/[0.12] text-palette-light">
                    <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                    REST API v1 &bull; Laravel {{ app()->version() }}
                </span>
                <h1 class="text-2xl sm:text-3xl font-bold tracking-tight text-palette-light">
                    Portfolio API Explorer
                </h1>
                <p class="text-sm text-palette-silver max-w-2xl">
                    Antarmuka interaktif untuk menguji endpoint REST API portofolio secara langsung dari browser, lengkap dengan status HTTP, waktu respons, dan contoh perintah <code class="font-mono text-palette-light">curl</code>.
                </p>
            </div>
            <div class="flex flex-wrap items-center gap-2 text-xs font-mono text-palette-silver">
                <span class="px-3 py-1.5 rounded-xl bg-black/30 border border-white/[0.08]">
                    Base URL: <span class="text-palette-light">{{ url('/api') }}</span>
                </span>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        {{-- Endpoint Catalog --}}
        <aside class="lg:col-span-5 backdrop-blur-2xl bg-white/[0.04] border border-white/[0.10] rounded-3xl p-4 sm:p-5 space-y-3">
            <div class="flex items-center justify-between px-2">
                <h2 class="text-sm font-semibold text-palette-light tracking-wide uppercase">Daftar Endpoint</h2>
                <span class="text-xs font-mono text-palette-charcoal">8 endpoints</span>
            </div>

            <div id="endpoint-list" class="space-y-2">
                {{-- Populated by JS --}}
            </div>
        </aside>

        {{-- Interactive Runner --}}
        <div class="lg:col-span-7 space-y-6">
            <div class="backdrop-blur-2xl bg-white/[0.04] border border-white/[0.10] rounded-3xl p-5 sm:p-6 space-y-5">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div class="flex items-center gap-3 min-w-0">
                        <span id="active-method" class="px-2.5 py-1 rounded-lg text-xs font-mono font-semibold bg-emerald-500/20 text-emerald-300 border border-emerald-500/30">
                            GET
                        </span>
                        <code id="active-path" class="text-sm font-mono text-palette-light truncate">/api/portfolio</code>
                    </div>
                    <button id="send-request-btn"
                            type="button"
                            class="inline-flex items-center justify-center gap-2 px-4 py-2 rounded-xl text-xs sm:text-sm font-semibold bg-palette-light text-[#121212] hover:bg-white transition-all cursor-pointer">
                        <span>Kirim Request</span>
                    </button>
                </div>

                <p id="active-description" class="text-xs sm:text-sm text-palette-silver">
                    Mengambil ringkasan seluruh data portofolio (profil, proyek, skill, pendidikan, pengalaman).
                </p>

                {{-- Query Params --}}
                <div id="query-params-section" class="hidden space-y-3 pt-2 border-t border-white/[0.08]">
                    <h3 class="text-xs font-semibold uppercase tracking-wider text-palette-silver">Query Parameters</h3>
                    <div id="query-params-fields" class="grid grid-cols-1 sm:grid-cols-2 gap-3"></div>
                </div>

                {{-- JSON Body --}}
                <div id="body-section" class="hidden space-y-2 pt-2 border-t border-white/[0.08]">
                    <div class="flex items-center justify-between">
                        <h3 class="text-xs font-semibold uppercase tracking-wider text-palette-silver">Request Body (JSON)</h3>
                        <span class="text-[11px] font-mono text-palette-charcoal">Content-Type: application/json</span>
                    </div>
                    <textarea id="request-body-input"
                              rows="8"
                              class="w-full rounded-2xl bg-black/40 border border-white/[0.10] p-3.5 text-xs font-mono text-palette-light focus:outline-none focus:border-white/30"></textarea>
                </div>

                {{-- cURL Preview --}}
                <div class="space-y-2 pt-2 border-t border-white/[0.08]">
                    <div class="flex items-center justify-between">
                        <h3 class="text-xs font-semibold uppercase tracking-wider text-palette-silver">cURL</h3>
                        <button id="copy-curl-btn" type="button" class="text-[11px] font-mono text-palette-silver hover:text-palette-light cursor-pointer">
                            Salin cURL
                        </button>
                    </div>
                    <pre id="curl-preview" class="rounded-2xl bg-black/40 border border-white/[0.08] p-3.5 text-xs font-mono text-palette-silver overflow-x-auto whitespace-pre-wrap break-all"></pre>
                </div>
            </div>

            {{-- Response Viewer --}}
            <div class="backdrop-blur-2xl bg-white/[0.04] border border-white/[0.10] rounded-3xl p-5 sm:p-6 space-y-4">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <h3 class="text-sm font-semibold text-palette-light">Response</h3>
                    <div class="flex items-center gap-2 text-xs font-mono">
                        <span id="response-status" class="px-2.5 py-1 rounded-lg bg-white/[0.06] text-palette-silver border border-white/[0.08]">
                            Menunggu request
                        </span>
                        <span id="response-time" class="px-2.5 py-1 rounded-lg bg-white/[0.06] text-palette-silver border border-white/[0.08]">
                            - ms
                        </span>
                    </div>
                </div>
                <pre id="response-output" class="rounded-2xl bg-black/50 border border-white/[0.08] p-4 text-xs font-mono text-palette-light overflow-x-auto max-h-[480px] leading-relaxed">{
  "info": "Pilih endpoint lalu klik 'Kirim Request' untuk melihat hasil JSON."
}</pre>
            </div>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const baseUrl = @json(url('/'));
    const firstProjectId = @json($projects->first()?->id ?? 1);

    const endpoints = [
        {
            id: 'summary',
            method: 'GET',
            path: '/api/portfolio',
            title: 'Ringkasan Portofolio',
            description: 'Mengambil seluruh data portofolio (profil, proyek, skill, pendidikan, pengalaman) beserta ringkasan jumlah.',
            params: [],
        },
        {
            id: 'profile',
            method: 'GET',
            path: '/api/profile',
            title: 'Profil Pribadi',
            description: 'Mengambil data profil utama pemilik portofolio.',
            params: [],
        },
        {
            id: 'projects',
            method: 'GET',
            path: '/api/projects',
            title: 'Daftar Proyek',
            description: 'Mengambil daftar proyek dengan dukungan filter featured, kategori, dan pencarian.',
            params: [
                { name: 'featured', label: 'featured (1 / 0)', placeholder: '1' },
                { name: 'kategori', label: 'kategori', placeholder: 'Backend' },
                { name: 'search', label: 'search', placeholder: 'Laravel' },
            ],
        },
        {
            id: 'project-detail',
            method: 'GET',
            path: `/api/projects/${firstProjectId}`,
            title: 'Detail Proyek',
            description: 'Mengambil detail satu proyek berdasarkan ID.',
            params: [],
        },
        {
            id: 'skills',
            method: 'GET',
            path: '/api/skills',
            title: 'Daftar Skill',
            description: 'Mengambil daftar skill. Bisa difilter berdasarkan kategori (spesialisasi / metodologi).',
            params: [
                { name: 'kategori', label: 'kategori (spesialisasi / metodologi)', placeholder: 'spesialisasi' },
            ],
        },
        {
            id: 'educations',
            method: 'GET',
            path: '/api/educations',
            title: 'Riwayat Pendidikan',
            description: 'Mengambil daftar riwayat pendidikan terurut.',
            params: [],
        },
        {
            id: 'experiences',
            method: 'GET',
            path: '/api/experiences',
            title: 'Pengalaman Kerja & Organisasi',
            description: 'Mengambil daftar pengalaman terurut.',
            params: [],
        },
        {
            id: 'contact',
            method: 'POST',
            path: '/api/contact',
            title: 'Kirim Pesan Kontak',
            description: 'Mengirim pesan kontak baru ke basis data melalui endpoint API.',
            params: [],
            body: {
                nama: 'Budi Santoso',
                email: 'budi@example.com',
                telepon: '081234567890',
                kategori: 'diskusi',
                layanan: 'backend',
                pesan: 'Halo, saya tertarik berdiskusi mengenai proyek REST API Laravel.',
            },
        },
    ];

    let activeEndpoint = endpoints[0];
    let paramValues = {};

    const listEl = document.getElementById('endpoint-list');
    const methodEl = document.getElementById('active-method');
    const pathEl = document.getElementById('active-path');
    const descEl = document.getElementById('active-description');
    const querySectionEl = document.getElementById('query-params-section');
    const queryFieldsEl = document.getElementById('query-params-fields');
    const bodySectionEl = document.getElementById('body-section');
    const bodyInputEl = document.getElementById('request-body-input');
    const curlPreviewEl = document.getElementById('curl-preview');
    const sendBtn = document.getElementById('send-request-btn');
    const copyCurlBtn = document.getElementById('copy-curl-btn');
    const statusEl = document.getElementById('response-status');
    const timeEl = document.getElementById('response-time');
    const outputEl = document.getElementById('response-output');

    function buildUrl() {
        const url = new URL(activeEndpoint.path, baseUrl);
        Object.entries(paramValues).forEach(([key, val]) => {
            if (val !== '') {
                url.searchParams.set(key, val);
            }
        });
        return url;
    }

    function updateCurl() {
        const url = buildUrl().toString();
        if (activeEndpoint.method === 'POST') {
            curlPreviewEl.textContent = `curl -X POST "${url}" \\\n  -H "Content-Type: application/json" \\\n  -H "Accept: application/json" \\\n  -d '${bodyInputEl.value.trim()}'`;
        } else {
            curlPreviewEl.textContent = `curl -X GET "${url}" -H "Accept: application/json"`;
        }
        pathEl.textContent = activeEndpoint.path + (buildUrl().search || '');
    }

    function renderEndpointList() {
        listEl.innerHTML = '';
        endpoints.forEach((ep) => {
            const isActive = ep.id === activeEndpoint.id;
            const badgeClass = ep.method === 'POST'
                ? 'bg-amber-500/20 text-amber-300 border-amber-500/30'
                : 'bg-emerald-500/20 text-emerald-300 border-emerald-500/30';

            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = `w-full text-left p-3 rounded-2xl border transition-all cursor-pointer ${
                isActive
                    ? 'bg-white/[0.10] border-white/25'
                    : 'bg-black/20 border-white/[0.06] hover:bg-white/[0.06]'
            }`;
            btn.innerHTML = `
                <div class="flex items-center justify-between gap-2">
                    <span class="text-xs font-semibold text-palette-light">${ep.title}</span>
                    <span class="px-2 py-0.5 rounded-md text-[10px] font-mono font-semibold border ${badgeClass}">${ep.method}</span>
                </div>
                <div class="mt-1 text-[11px] font-mono text-palette-silver truncate">${ep.path}</div>
            `;
            btn.addEventListener('click', () => selectEndpoint(ep));
            listEl.appendChild(btn);
        });
    }

    function selectEndpoint(ep) {
        activeEndpoint = ep;
        paramValues = {};

        methodEl.textContent = ep.method;
        methodEl.className = ep.method === 'POST'
            ? 'px-2.5 py-1 rounded-lg text-xs font-mono font-semibold bg-amber-500/20 text-amber-300 border border-amber-500/30'
            : 'px-2.5 py-1 rounded-lg text-xs font-mono font-semibold bg-emerald-500/20 text-emerald-300 border border-emerald-500/30';

        descEl.textContent = ep.description;

        if (ep.params.length > 0) {
            querySectionEl.classList.remove('hidden');
            queryFieldsEl.innerHTML = '';
            ep.params.forEach((p) => {
                const wrapper = document.createElement('div');
                wrapper.className = 'space-y-1';
                wrapper.innerHTML = `
                    <label class="block text-[11px] font-mono text-palette-silver">${p.label}</label>
                    <input type="text" placeholder="${p.placeholder}"
                           class="w-full rounded-xl bg-black/40 border border-white/[0.10] px-3 py-2 text-xs font-mono text-palette-light focus:outline-none focus:border-white/30" />
                `;
                const input = wrapper.querySelector('input');
                input.addEventListener('input', (e) => {
                    paramValues[p.name] = e.target.value.trim();
                    updateCurl();
                });
                queryFieldsEl.appendChild(wrapper);
            });
        } else {
            querySectionEl.classList.add('hidden');
            queryFieldsEl.innerHTML = '';
        }

        if (ep.method === 'POST') {
            bodySectionEl.classList.remove('hidden');
            bodyInputEl.value = JSON.stringify(ep.body, null, 2);
        } else {
            bodySectionEl.classList.add('hidden');
            bodyInputEl.value = '';
        }

        renderEndpointList();
        updateCurl();
    }

    bodyInputEl.addEventListener('input', updateCurl);

    copyCurlBtn.addEventListener('click', async () => {
        try {
            await navigator.clipboard.writeText(curlPreviewEl.textContent);
            copyCurlBtn.textContent = 'Tersalin!';
            setTimeout(() => { copyCurlBtn.textContent = 'Salin cURL'; }, 1500);
        } catch {
            copyCurlBtn.textContent = 'Gagal menyalin';
        }
    });

    sendBtn.addEventListener('click', async () => {
        const url = buildUrl().toString();
        const options = {
            method: activeEndpoint.method,
            headers: {
                'Accept': 'application/json',
            },
        };

        if (activeEndpoint.method === 'POST') {
            options.headers['Content-Type'] = 'application/json';
            options.body = bodyInputEl.value;
        }

        sendBtn.disabled = true;
        sendBtn.textContent = 'Mengirim...';
        const start = performance.now();

        try {
            const res = await fetch(url, options);
            const elapsed = Math.round(performance.now() - start);
            const text = await res.text();

            statusEl.textContent = `HTTP ${res.status} ${res.statusText}`;
            statusEl.className = res.ok
                ? 'px-2.5 py-1 rounded-lg bg-emerald-500/20 text-emerald-300 border border-emerald-500/30'
                : 'px-2.5 py-1 rounded-lg bg-rose-500/20 text-rose-300 border border-rose-500/30';
            timeEl.textContent = `${elapsed} ms`;

            try {
                outputEl.textContent = JSON.stringify(JSON.parse(text), null, 2);
            } catch {
                outputEl.textContent = text;
            }
        } catch (err) {
            statusEl.textContent = 'Network Error';
            statusEl.className = 'px-2.5 py-1 rounded-lg bg-rose-500/20 text-rose-300 border border-rose-500/30';
            timeEl.textContent = '- ms';
            outputEl.textContent = String(err);
        } finally {
            sendBtn.disabled = false;
            sendBtn.textContent = 'Kirim Request';
        }
    });

    selectEndpoint(endpoints[0]);
});
</script>
@endsection
