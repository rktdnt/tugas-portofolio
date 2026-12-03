@extends('layouts.admin')

@section('title', 'Kelola Proyek')
@section('header', 'Proyek Portofolio')

@section('content')
    <div class="flex items-center justify-between">
        <p class="text-xs sm:text-sm text-palette-silver">Kelola daftar proyek yang tampil di Beranda dan halaman Proyek.</p>
        <a href="{{ route('admin.projects.create') }}" class="px-5 py-2.5 rounded-full text-xs font-bold text-palette-dark bg-palette-light hover:bg-[#e5e5e5] transition-colors">
            + Tambah Proyek
        </a>
    </div>

    <div class="overflow-x-auto rounded-2xl border border-apple-borderRim bg-apple-glassBase shadow-glass-sm">
        <table class="w-full text-left text-xs sm:text-sm min-w-[680px]">
            <thead class="bg-white/[0.06] border-b border-white/[0.12] text-palette-light font-mono">
                <tr>
                    <th class="p-4">Urutan</th>
                    <th class="p-4">Nama Proyek</th>
                    <th class="p-4">Kategori</th>
                    <th class="p-4">Status</th>
                    <th class="p-4">Unggulan</th>
                    <th class="p-4 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-white/[0.06] text-palette-silver">
                @forelse ($projects as $project)
                    <tr class="hover:bg-white/[0.04]">
                        <td class="p-4 font-mono text-palette-light">{{ $project->urutan }}</td>
                        <td class="p-4 font-semibold text-palette-light">{{ $project->nama }} <span class="text-xs font-mono text-palette-silver">({{ $project->singkatan }})</span></td>
                        <td class="p-4">{{ $project->kategori }}</td>
                        <td class="p-4">{{ $project->status }}</td>
                        <td class="p-4">{{ $project->is_featured ? 'Ya' : 'Tidak' }}</td>
                        <td class="p-4 text-right space-x-3">
                            <a href="{{ route('admin.projects.edit', $project) }}" class="text-palette-light underline font-mono text-xs">Edit</a>
                            <form action="{{ route('admin.projects.destroy', $project) }}" method="POST" class="inline" onsubmit="return confirm('Hapus proyek ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-rose-300 hover:text-rose-200 font-mono text-xs cursor-pointer">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="p-6 text-center text-palette-silver">Belum ada data proyek.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
