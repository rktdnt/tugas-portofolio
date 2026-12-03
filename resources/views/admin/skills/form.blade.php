@extends('layouts.admin')

@section('title', $isEdit ? 'Edit Skill' : 'Tambah Skill')
@section('header', $isEdit ? 'Edit Skill / Metodologi' : 'Tambah Skill / Metodologi')

@section('content')
    <div class="p-6 sm:p-8 bg-apple-glassBase border border-apple-borderRim rounded-2xl shadow-glass-sm max-w-2xl">
        <form action="{{ $isEdit ? route('admin.skills.update', $skill) : route('admin.skills.store') }}" method="POST" class="space-y-4">
            @csrf
            @if ($isEdit)
                @method('PUT')
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="kategori" class="block text-xs font-medium text-palette-light mb-1.5">Kategori *</label>
                    <select id="kategori" name="kategori" class="w-full px-4 py-2.5 bg-[#191919] border border-apple-borderRim rounded-xl text-palette-light text-sm">
                        <option value="spesialisasi" @selected(old('kategori', $skill->kategori) === 'spesialisasi')>spesialisasi</option>
                        <option value="metodologi" @selected(old('kategori', $skill->kategori) === 'metodologi')>metodologi</option>
                    </select>
                </div>
                <div>
                    <label for="urutan" class="block text-xs font-medium text-palette-light mb-1.5">Urutan</label>
                    <input type="number" id="urutan" name="urutan" value="{{ old('urutan', $skill->urutan) }}" min="0"
                           class="w-full px-4 py-2.5 bg-white/[0.04] border border-apple-borderRim rounded-xl text-palette-light text-sm" />
                </div>
            </div>

            <div>
                <label for="judul" class="block text-xs font-medium text-palette-light mb-1.5">Judul *</label>
                <input type="text" id="judul" name="judul" value="{{ old('judul', $skill->judul) }}" required
                       class="w-full px-4 py-2.5 bg-white/[0.04] border border-apple-borderRim rounded-xl text-palette-light text-sm" />
            </div>

            <div>
                <label for="detail" class="block text-xs font-medium text-palette-light mb-1.5">Detail *</label>
                <textarea id="detail" name="detail" rows="3" required
                          class="w-full px-4 py-2.5 bg-white/[0.04] border border-apple-borderRim rounded-xl text-palette-light text-sm">{{ old('detail', $skill->detail) }}</textarea>
            </div>

            <div class="flex gap-3 pt-2">
                <button type="submit" class="px-6 py-2.5 rounded-full font-bold text-sm text-palette-dark bg-palette-light hover:bg-[#e5e5e5] transition-colors cursor-pointer">
                    {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Skill' }}
                </button>
                <a href="{{ route('admin.skills.index') }}" class="px-6 py-2.5 rounded-full font-semibold text-sm text-palette-light bg-white/[0.08] border border-apple-borderRim hover:bg-white/[0.14]">
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection
