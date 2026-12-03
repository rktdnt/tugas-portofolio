@extends('layouts.admin')

@section('title', 'Pesan Masuk')
@section('header', 'Kotak Pesan Kontak')

@section('content')
    <div class="flex items-center justify-between flex-wrap gap-3">
        <div class="flex items-center gap-2 text-xs font-mono">
            <a href="{{ route('admin.messages.index') }}"
               class="px-4 py-2 rounded-full border {{ $filter === 'all' ? 'bg-palette-light text-palette-dark border-white font-bold' : 'bg-white/[0.06] text-palette-silver border-apple-borderRim' }}">
                Semua
            </a>
            <a href="{{ route('admin.messages.index', ['filter' => 'unread']) }}"
               class="px-4 py-2 rounded-full border {{ $filter === 'unread' ? 'bg-palette-light text-palette-dark border-white font-bold' : 'bg-white/[0.06] text-palette-silver border-apple-borderRim' }}">
                Belum Dibaca ({{ $unreadCount }})
            </a>
        </div>
    </div>

    <div class="overflow-x-auto rounded-2xl border border-apple-borderRim bg-apple-glassBase shadow-glass-sm">
        <table class="w-full text-left text-xs sm:text-sm min-w-[680px]">
            <thead class="bg-white/[0.06] border-b border-white/[0.12] text-palette-light font-mono">
                <tr>
                    <th class="p-4">Status</th>
                    <th class="p-4">Pengirim</th>
                    <th class="p-4">Kategori / Layanan</th>
                    <th class="p-4">Pesan</th>
                    <th class="p-4 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-white/[0.06] text-palette-silver">
                @forelse ($messages as $msg)
                    <tr class="hover:bg-white/[0.04]">
                        <td class="p-4">
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-mono {{ $msg->is_read ? 'bg-white/[0.06] text-palette-silver' : 'bg-palette-light text-palette-dark font-bold' }}">
                                {{ $msg->is_read ? 'Dibaca' : 'Baru' }}
                            </span>
                        </td>
                        <td class="p-4">
                            <div class="font-semibold text-palette-light">{{ $msg->nama }}</div>
                            <div class="text-xs font-mono">{{ $msg->email }}</div>
                        </td>
                        <td class="p-4 font-mono text-xs">{{ $msg->kategori }} / {{ $msg->layanan }}</td>
                        <td class="p-4 max-w-xs truncate">{{ $msg->pesan }}</td>
                        <td class="p-4 text-right space-x-3">
                            <a href="{{ route('admin.messages.show', $msg) }}" class="text-palette-light underline font-mono text-xs">Buka</a>
                            <form action="{{ route('admin.messages.destroy', $msg) }}" method="POST" class="inline" onsubmit="return confirm('Hapus pesan ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-rose-300 hover:text-rose-200 font-mono text-xs cursor-pointer">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="p-6 text-center text-palette-silver">Tidak ada pesan kontak.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
