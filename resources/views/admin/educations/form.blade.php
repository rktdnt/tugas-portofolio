@extends('layouts.admin')

@section('title', $isEdit ? 'Edit Pendidikan' : 'Tambah Pendidikan')
@section('header', $isEdit ? 'Edit Riwayat Pendidikan' : 'Tambah Riwayat Pendidikan')

@section('content')
    <div class="p-6 sm:p-8 bg-apple-glassBase border border-apple-borderRim rounded-2xl shadow-glass-sm max-w-2xl">
        <form action="{{ $isEdit ? route('admin.educations.update', $education) : route('admin.educations.store') }}" method="POST" class="space-y-4">
            @csrf
            @if ($isEdit)
                @method('PUT')
            @endif

            <div>
                <label for="jurusan" class="block text-xs font-medium text-palette-light mb-1.5">Jurusan / Program Studi *</label>
                <input type="text" id="jurusan" name="jurusan" value="{{ old('jurusan', $education->jurusan) }}" required
                       class="w-full px-4 py-2.5 bg-white/[0.04] border border-apple-borderRim rounded-xl text-palette-light text-sm" />
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="instansi" class="block text-xs font-medium text-palette-light mb-1.5">Instansi *</label>
                    <input type="text" id="instansi" name="instansi" value="{{ old('instansi', $education->instansi) }}" required
                           class="w-full px-4 py-2.5 bg-white/[0.04] border border-apple-borderRim rounded-xl text-palette-light text-sm" />
                </div>
                <div>
                    <label for="periode" class="block text-xs font-medium text-palette-light mb-1.5">Periode *</label>
                    <input type="text" id="periode" name="periode" value="{{ old('periode', $education->periode) }}" required
                           class="w-full px-4 py-2.5 bg-white/[0.04] border border-apple-borderRim rounded-xl text-palette-light text-sm" />
                </div>
            </div>

            <div>
                <label for="urutan" class="block text-xs font-medium text-palette-light mb-1.5">Urutan</label>
                <input type="number" id="urutan" name="urutan" value="{{ old('urutan', $education->urutan) }}" min="0"
                       class="w-full px-4 py-2.5 bg-white/[0.04] border border-apple-borderRim rounded-xl text-palette-light text-sm" />
            </div>

            <div>
                <label for="deskripsi" class="block text-xs font-medium text-palette-light mb-1.5">Deskripsi</label>
                <textarea id="deskripsi" name="deskripsi" rows="3"
                          class="w-full px-4 py-2.5 bg-white/[0.04] border border-apple-borderRim rounded-xl text-palette-light text-sm">{{ old('deskripsi', $education->deskripsi) }}</textarea>
            </div>

            <div class="flex gap-3 pt-2">
                <button type="submit" class="px-6 py-2.5 rounded-full font-bold text-sm text-palette-dark bg-palette-light hover:bg-[#e5e5e5] transition-colors cursor-pointer">
                    {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Pendidikan' }}
                </button>
                <a href="{{ route('admin.educations.index') }}" class="px-6 py-2.5 rounded-full font-semibold text-sm text-palette-light bg-white/[0.08] border border-apple-borderRim hover:bg-white/[0.14]">
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection
