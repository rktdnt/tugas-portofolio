@extends('layouts.admin')

@section('title', $isEdit ? 'Edit Proyek' : 'Tambah Proyek')
@section('header', $isEdit ? 'Edit Proyek' : 'Tambah Proyek Baru')

@section('content')
    <div class="p-6 sm:p-8 bg-apple-glassBase border border-apple-borderRim rounded-2xl shadow-glass-sm max-w-4xl">
        <form action="{{ $isEdit ? route('admin.projects.update', $project) : route('admin.projects.store') }}" method="POST" class="space-y-4">
            @csrf
            @if ($isEdit)
                @method('PUT')
            @endif

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="md:col-span-2">
                    <label for="nama" class="block text-xs font-medium text-palette-light mb-1.5">Nama Proyek *</label>
                    <input type="text" id="nama" name="nama" value="{{ old('nama', $project->nama) }}" required
                           class="w-full px-4 py-2.5 bg-white/[0.04] border border-apple-borderRim rounded-xl text-palette-light text-sm" />
                </div>
                <div>
                    <label for="singkatan" class="block text-xs font-medium text-palette-light mb-1.5">Singkatan *</label>
                    <input type="text" id="singkatan" name="singkatan" value="{{ old('singkatan', $project->singkatan) }}" required maxlength="10"
                           class="w-full px-4 py-2.5 bg-white/[0.04] border border-apple-borderRim rounded-xl text-palette-light text-sm" />
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label for="kategori" class="block text-xs font-medium text-palette-light mb-1.5">Kategori *</label>
                    <input type="text" id="kategori" name="kategori" value="{{ old('kategori', $project->kategori) }}" required
                           class="w-full px-4 py-2.5 bg-white/[0.04] border border-apple-borderRim rounded-xl text-palette-light text-sm" />
                </div>
                <div>
                    <label for="peran" class="block text-xs font-medium text-palette-light mb-1.5">Peran</label>
                    <input type="text" id="peran" name="peran" value="{{ old('peran', $project->peran) }}"
                           class="w-full px-4 py-2.5 bg-white/[0.04] border border-apple-borderRim rounded-xl text-palette-light text-sm" />
                </div>
                <div>
                    <label for="status" class="block text-xs font-medium text-palette-light mb-1.5">Status *</label>
                    <input type="text" id="status" name="status" value="{{ old('status', $project->status) }}" required
                           class="w-full px-4 py-2.5 bg-white/[0.04] border border-apple-borderRim rounded-xl text-palette-light text-sm" />
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label for="meta" class="block text-xs font-medium text-palette-light mb-1.5">Meta Info</label>
                    <input type="text" id="meta" name="meta" value="{{ old('meta', $project->meta) }}"
                           class="w-full px-4 py-2.5 bg-white/[0.04] border border-apple-borderRim rounded-xl text-palette-light text-sm" />
                </div>
                <div>
                    <label for="tahun" class="block text-xs font-medium text-palette-light mb-1.5">Tahun</label>
                    <input type="text" id="tahun" name="tahun" value="{{ old('tahun', $project->tahun) }}"
                           class="w-full px-4 py-2.5 bg-white/[0.04] border border-apple-borderRim rounded-xl text-palette-light text-sm" />
                </div>
                <div>
                    <label for="urutan" class="block text-xs font-medium text-palette-light mb-1.5">Urutan</label>
                    <input type="number" id="urutan" name="urutan" value="{{ old('urutan', $project->urutan) }}" min="0"
                           class="w-full px-4 py-2.5 bg-white/[0.04] border border-apple-borderRim rounded-xl text-palette-light text-sm" />
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="link_url" class="block text-xs font-medium text-palette-light mb-1.5">Link URL</label>
                    <input type="url" id="link_url" name="link_url" value="{{ old('link_url', $project->link_url) }}"
                           class="w-full px-4 py-2.5 bg-white/[0.04] border border-apple-borderRim rounded-xl text-palette-light text-sm" />
                </div>
                <div>
                    <label for="link_text" class="block text-xs font-medium text-palette-light mb-1.5">Teks Tombol Link</label>
                    <input type="text" id="link_text" name="link_text" value="{{ old('link_text', $project->link_text) }}"
                           class="w-full px-4 py-2.5 bg-white/[0.04] border border-apple-borderRim rounded-xl text-palette-light text-sm" />
                </div>
            </div>

            <div>
                <label for="deskripsi" class="block text-xs font-medium text-palette-light mb-1.5">Deskripsi</label>
                <textarea id="deskripsi" name="deskripsi" rows="3"
                          class="w-full px-4 py-2.5 bg-white/[0.04] border border-apple-borderRim rounded-xl text-palette-light text-sm">{{ old('deskripsi', $project->deskripsi) }}</textarea>
            </div>

            <div>
                <label for="teknologi_text" class="block text-xs font-medium text-palette-light mb-1.5">Teknologi (pisahkan dengan koma)</label>
                <input type="text" id="teknologi_text" name="teknologi_text" value="{{ old('teknologi_text', implode(', ', $project->teknologi ?? [])) }}"
                       class="w-full px-4 py-2.5 bg-white/[0.04] border border-apple-borderRim rounded-xl text-palette-light text-sm" />
            </div>

            <div>
                <label for="fitur_kunci_text" class="block text-xs font-medium text-palette-light mb-1.5">Fitur Kunci (1 fitur per baris)</label>
                <textarea id="fitur_kunci_text" name="fitur_kunci_text" rows="4"
                          class="w-full px-4 py-2.5 bg-white/[0.04] border border-apple-borderRim rounded-xl text-palette-light text-sm">{{ old('fitur_kunci_text', implode("\n", $project->fitur_kunci ?? [])) }}</textarea>
            </div>

            <label class="flex items-center gap-2 text-xs text-palette-light cursor-pointer pt-1">
                <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $project->is_featured)) class="accent-white w-4 h-4" />
                <span>Tampilkan di bagian Proyek Unggulan (Beranda)</span>
            </label>

            <div class="flex gap-3 pt-2">
                <button type="submit" class="px-6 py-2.5 rounded-full font-bold text-sm text-palette-dark bg-palette-light hover:bg-[#e5e5e5] transition-colors cursor-pointer">
                    {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Proyek' }}
                </button>
                <a href="{{ route('admin.projects.index') }}" class="px-6 py-2.5 rounded-full font-semibold text-sm text-palette-light bg-white/[0.08] border border-apple-borderRim hover:bg-white/[0.14]">
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection
