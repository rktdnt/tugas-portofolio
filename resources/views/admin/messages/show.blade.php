@extends('layouts.admin')

@section('title', 'Detail Pesan')
@section('header', 'Detail Pesan Kontak')

@section('content')
    <div class="p-6 sm:p-8 bg-apple-glassBase border border-apple-borderRim rounded-2xl shadow-glass-sm max-w-3xl space-y-6">
        <div class="flex flex-wrap items-start justify-between gap-4 border-b border-apple-borderSubtle pb-4">
            <div>
                <h2 class="text-xl font-bold text-palette-light">{{ $message->nama }}</h2>
                <div class="text-xs font-mono text-palette-silver mt-1">
                    {{ $message->email }}
                    @if ($message->telepon)
                        &bull; {{ $message->telepon }}
                    @endif
                </div>
            </div>
            <span class="px-3 py-1 rounded-full text-xs font-mono {{ $message->is_read ? 'bg-white/[0.08] text-palette-silver' : 'bg-palette-light text-palette-dark font-bold' }}">
                {{ $message->is_read ? 'Sudah Dibaca' : 'Belum Dibaca' }}
            </span>
        </div>

        <div class="grid grid-cols-2 gap-4 text-xs font-mono">
            <div class="p-3 rounded-xl bg-white/[0.03] border border-white/10">
                <div class="text-palette-silver">Kategori</div>
                <div class="text-palette-light font-semibold mt-0.5">{{ $message->kategori }}</div>
            </div>
            <div class="p-3 rounded-xl bg-white/[0.03] border border-white/10">
                <div class="text-palette-silver">Bidang / Layanan</div>
                <div class="text-palette-light font-semibold mt-0.5">{{ $message->layanan }}</div>
            </div>
        </div>

        <div class="p-4 rounded-xl bg-white/[0.03] border border-white/10 text-sm text-palette-light leading-relaxed whitespace-pre-line">
            {{ $message->pesan }}
        </div>

        <div class="flex flex-wrap items-center gap-3 pt-2">
            <a href="mailto:{{ $message->email }}" class="px-5 py-2.5 rounded-full text-xs font-bold text-palette-dark bg-palette-light hover:bg-[#e5e5e5] transition-colors">
                Balas via Email &rarr;
            </a>

            <form action="{{ route('admin.messages.toggle-read', $message) }}" method="POST">
                @csrf
                @method('PATCH')
                <button type="submit" class="px-5 py-2.5 rounded-full text-xs font-semibold text-palette-light bg-white/[0.08] border border-apple-borderRim hover:bg-white/[0.14] cursor-pointer">
                    Tandai {{ $message->is_read ? 'Belum Dibaca' : 'Sudah Dibaca' }}
                </button>
            </form>

            <form action="{{ route('admin.messages.destroy', $message) }}" method="POST" onsubmit="return confirm('Hapus pesan ini?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="px-5 py-2.5 rounded-full text-xs font-semibold text-rose-300 bg-rose-950/40 border border-rose-500/30 hover:bg-rose-950/70 cursor-pointer">
                    Hapus Pesan
                </button>
            </form>

            <a href="{{ route('admin.messages.index') }}" class="ml-auto text-xs font-mono text-palette-silver hover:text-palette-light underline">
                &larr; Kembali
            </a>
        </div>
    </div>
@endsection
