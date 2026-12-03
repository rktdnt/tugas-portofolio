@extends('layouts.admin')

@section('title', 'Dashboard')
@section('header', 'Dashboard Overview')

@section('content')
    {{-- Stat Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="p-5 bg-apple-glassBase border border-apple-borderRim rounded-2xl shadow-glass-sm">
            <div class="text-xs font-mono text-palette-silver">Total Proyek</div>
            <div class="text-3xl font-extrabold text-palette-light mt-1">{{ $stats['projects'] }}</div>
            <div class="text-[11px] text-palette-silver mt-1">{{ $stats['featured_projects'] }} proyek unggulan</div>
        </div>
        <div class="p-5 bg-apple-glassBase border border-apple-borderRim rounded-2xl shadow-glass-sm">
            <div class="text-xs font-mono text-palette-silver">Skill &amp; Metodologi</div>
            <div class="text-3xl font-extrabold text-palette-light mt-1">{{ $stats['skills'] }}</div>
            <div class="text-[11px] text-palette-silver mt-1">Tersimpan di tbl_skill</div>
        </div>
        <div class="p-5 bg-apple-glassBase border border-apple-borderRim rounded-2xl shadow-glass-sm">
            <div class="text-xs font-mono text-palette-silver">Pendidikan &amp; Pengalaman</div>
            <div class="text-3xl font-extrabold text-palette-light mt-1">{{ $stats['educations'] + $stats['experiences'] }}</div>
            <div class="text-[11px] text-palette-silver mt-1">{{ $stats['educations'] }} akademik &bull; {{ $stats['experiences'] }} organisasi</div>
        </div>
        <div class="p-5 bg-apple-glassBase border border-apple-borderRim rounded-2xl shadow-glass-sm">
            <div class="text-xs font-mono text-palette-silver">Pesan Masuk</div>
            <div class="text-3xl font-extrabold text-palette-light mt-1">{{ $stats['messages'] }}</div>
            <div class="text-[11px] text-palette-silver mt-1">{{ $stats['unread_messages'] }} belum dibaca</div>
        </div>
    </div>

    {{-- Quick Actions --}}
    <div class="flex flex-wrap gap-3">
        <a href="{{ route('admin.projects.create') }}" class="px-5 py-2.5 rounded-full text-xs font-bold text-palette-dark bg-palette-light hover:bg-[#e5e5e5] transition-colors">
            + Tambah Proyek
        </a>
        <a href="{{ route('admin.profile.edit') }}" class="px-5 py-2.5 rounded-full text-xs font-semibold text-palette-light bg-white/[0.08] border border-apple-borderRim hover:bg-white/[0.14] transition-colors">
            Edit Profil Pribadi
        </a>
        <a href="{{ route('admin.messages.index') }}" class="px-5 py-2.5 rounded-full text-xs font-semibold text-palette-light bg-white/[0.08] border border-apple-borderRim hover:bg-white/[0.14] transition-colors">
            Buka Kotak Pesan ({{ $stats['unread_messages'] }})
        </a>
    </div>

    {{-- 2 Column Grid --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="p-6 bg-apple-glassBase border border-apple-borderRim rounded-2xl shadow-glass-sm space-y-4">
            <div class="flex items-center justify-between">
                <h2 class="font-bold text-palette-light">Pesan Kontak Terbaru</h2>
                <a href="{{ route('admin.messages.index') }}" class="text-xs font-mono text-palette-silver hover:text-palette-light underline">Semua &rarr;</a>
            </div>
            <div class="space-y-3">
                @forelse ($recentMessages as $msg)
                    <a href="{{ route('admin.messages.show', $msg) }}" class="block p-3.5 rounded-xl bg-white/[0.03] border border-white/10 hover:bg-white/[0.07] transition-colors">
                        <div class="flex items-center justify-between gap-2">
                            <span class="font-semibold text-sm text-palette-light">{{ $msg->nama }}</span>
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-mono {{ $msg->is_read ? 'bg-white/[0.06] text-palette-silver' : 'bg-palette-light text-palette-dark font-bold' }}">
                                {{ $msg->is_read ? 'Dibaca' : 'Baru' }}
                            </span>
                        </div>
                        <div class="text-xs text-palette-silver mt-1 line-clamp-1">{{ $msg->pesan }}</div>
                    </a>
                @empty
                    <p class="text-xs text-palette-silver">Belum ada pesan masuk.</p>
                @endforelse
            </div>
        </div>

        <div class="p-6 bg-apple-glassBase border border-apple-borderRim rounded-2xl shadow-glass-sm space-y-4">
            <div class="flex items-center justify-between">
                <h2 class="font-bold text-palette-light">Daftar Proyek Teratas</h2>
                <a href="{{ route('admin.projects.index') }}" class="text-xs font-mono text-palette-silver hover:text-palette-light underline">Kelola &rarr;</a>
            </div>
            <div class="space-y-3">
                @forelse ($projects as $prj)
                    <div class="p-3.5 rounded-xl bg-white/[0.03] border border-white/10 flex items-center justify-between gap-3">
                        <div>
                            <div class="font-semibold text-sm text-palette-light">{{ $prj->nama }}</div>
                            <div class="text-xs font-mono text-palette-silver">{{ $prj->kategori }} &bull; {{ $prj->status }}</div>
                        </div>
                        <a href="{{ route('admin.projects.edit', $prj) }}" class="text-xs font-mono text-palette-light underline">Edit</a>
                    </div>
                @empty
                    <p class="text-xs text-palette-silver">Belum ada proyek.</p>
                @endforelse
            </div>
        </div>
    </div>
@endsection
