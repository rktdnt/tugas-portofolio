@extends('layouts.admin')

@section('title', 'Kelola Skill & Metodologi')
@section('header', 'Skill & Metodologi Kerja')

@section('content')
    <div class="flex items-center justify-between">
        <p class="text-xs sm:text-sm text-palette-silver">Kelola spesialisasi teknologi dan alur metodologi kerja.</p>
        <a href="{{ route('admin.skills.create') }}" class="px-5 py-2.5 rounded-full text-xs font-bold text-palette-dark bg-palette-light hover:bg-[#e5e5e5] transition-colors">
            + Tambah Skill
        </a>
    </div>

    <div class="overflow-x-auto rounded-2xl border border-apple-borderRim bg-apple-glassBase shadow-glass-sm">
        <table class="w-full text-left text-xs sm:text-sm min-w-[600px]">
            <thead class="bg-white/[0.06] border-b border-white/[0.12] text-palette-light font-mono">
                <tr>
                    <th class="p-4">Urutan</th>
                    <th class="p-4">Kategori</th>
                    <th class="p-4">Judul</th>
                    <th class="p-4">Detail</th>
                    <th class="p-4 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-white/[0.06] text-palette-silver">
                @forelse ($skills as $skill)
                    <tr class="hover:bg-white/[0.04]">
                        <td class="p-4 font-mono text-palette-light">{{ $skill->urutan }}</td>
                        <td class="p-4 font-mono">{{ $skill->kategori }}</td>
                        <td class="p-4 font-semibold text-palette-light">{{ $skill->judul }}</td>
                        <td class="p-4">{{ $skill->detail }}</td>
                        <td class="p-4 text-right space-x-3">
                            <a href="{{ route('admin.skills.edit', $skill) }}" class="text-palette-light underline font-mono text-xs">Edit</a>
                            <form action="{{ route('admin.skills.destroy', $skill) }}" method="POST" class="inline" onsubmit="return confirm('Hapus skill ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-rose-300 hover:text-rose-200 font-mono text-xs cursor-pointer">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="p-6 text-center text-palette-silver">Belum ada data skill.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
