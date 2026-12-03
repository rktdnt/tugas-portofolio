@extends('layouts.admin')

@section('title', 'Edit Profil')
@section('header', 'Profil Pribadi & Identitas')

@section('content')
    <div class="p-6 sm:p-8 bg-apple-glassBase border border-apple-borderRim rounded-2xl shadow-glass-sm max-w-4xl">
        <form action="{{ route('admin.profile.update') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="nama" class="block text-xs font-medium text-palette-light mb-1.5">Nama Lengkap *</label>
                    <input type="text" id="nama" name="nama" value="{{ old('nama', $profile->nama) }}" required
                           class="w-full px-4 py-2.5 bg-white/[0.04] border border-apple-borderRim rounded-xl text-palette-light text-sm" />
                </div>
                <div>
                    <label for="tagline" class="block text-xs font-medium text-palette-light mb-1.5">Tagline *</label>
                    <input type="text" id="tagline" name="tagline" value="{{ old('tagline', $profile->tagline) }}" required
                           class="w-full px-4 py-2.5 bg-white/[0.04] border border-apple-borderRim rounded-xl text-palette-light text-sm" />
                </div>
                <div>
                    <label for="domisili" class="block text-xs font-medium text-palette-light mb-1.5">Domisili *</label>
                    <input type="text" id="domisili" name="domisili" value="{{ old('domisili', $profile->domisili) }}" required
                           class="w-full px-4 py-2.5 bg-white/[0.04] border border-apple-borderRim rounded-xl text-palette-light text-sm" />
                </div>
                <div>
                    <label for="email" class="block text-xs font-medium text-palette-light mb-1.5">Email Resmi *</label>
                    <input type="email" id="email" name="email" value="{{ old('email', $profile->email) }}" required
                           class="w-full px-4 py-2.5 bg-white/[0.04] border border-apple-borderRim rounded-xl text-palette-light text-sm" />
                </div>
            </div>

            <div>
                <label for="status_kerja" class="block text-xs font-medium text-palette-light mb-1.5">Status Kerja / Ketersediaan</label>
                <input type="text" id="status_kerja" name="status_kerja" value="{{ old('status_kerja', $profile->status_kerja) }}"
                       class="w-full px-4 py-2.5 bg-white/[0.04] border border-apple-borderRim rounded-xl text-palette-light text-sm" />
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label for="github_url" class="block text-xs font-medium text-palette-light mb-1.5">GitHub URL</label>
                    <input type="url" id="github_url" name="github_url" value="{{ old('github_url', $profile->github_url) }}"
                           class="w-full px-4 py-2.5 bg-white/[0.04] border border-apple-borderRim rounded-xl text-palette-light text-sm" />
                </div>
                <div>
                    <label for="linkedin_url" class="block text-xs font-medium text-palette-light mb-1.5">LinkedIn URL</label>
                    <input type="url" id="linkedin_url" name="linkedin_url" value="{{ old('linkedin_url', $profile->linkedin_url) }}"
                           class="w-full px-4 py-2.5 bg-white/[0.04] border border-apple-borderRim rounded-xl text-palette-light text-sm" />
                </div>
                <div>
                    <label for="website_url" class="block text-xs font-medium text-palette-light mb-1.5">Website URL</label>
                    <input type="url" id="website_url" name="website_url" value="{{ old('website_url', $profile->website_url) }}"
                           class="w-full px-4 py-2.5 bg-white/[0.04] border border-apple-borderRim rounded-xl text-palette-light text-sm" />
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="avatar" class="block text-xs font-medium text-palette-light mb-1.5">Path Avatar</label>
                    <input type="text" id="avatar" name="avatar" value="{{ old('avatar', $profile->avatar) }}"
                           class="w-full px-4 py-2.5 bg-white/[0.04] border border-apple-borderRim rounded-xl text-palette-light text-sm" />
                </div>
                <div>
                    <label for="avatar_file" class="block text-xs font-medium text-palette-light mb-1.5">Upload Avatar Baru (Opsional)</label>
                    <input type="file" id="avatar_file" name="avatar_file" accept="image/*"
                           class="w-full px-4 py-2 bg-white/[0.04] border border-apple-borderRim rounded-xl text-palette-silver text-xs" />
                </div>
            </div>

            <div>
                <label for="bio_ringkas" class="block text-xs font-medium text-palette-light mb-1.5">Bio Ringkas (Hero)</label>
                <textarea id="bio_ringkas" name="bio_ringkas" rows="3"
                          class="w-full px-4 py-2.5 bg-white/[0.04] border border-apple-borderRim rounded-xl text-palette-light text-sm">{{ old('bio_ringkas', $profile->bio_ringkas) }}</textarea>
            </div>

            <div>
                <label for="bio_lengkap_text" class="block text-xs font-medium text-palette-light mb-1.5">Bio Lengkap (1 paragraf per baris)</label>
                <textarea id="bio_lengkap_text" name="bio_lengkap_text" rows="5"
                          class="w-full px-4 py-2.5 bg-white/[0.04] border border-apple-borderRim rounded-xl text-palette-light text-sm">{{ old('bio_lengkap_text', implode("\n", $profile->bio_lengkap ?? [])) }}</textarea>
            </div>

            <div>
                <label for="badges_text" class="block text-xs font-medium text-palette-light mb-1.5">Badges (pisahkan dengan koma)</label>
                <input type="text" id="badges_text" name="badges_text" value="{{ old('badges_text', implode(', ', $profile->badges ?? [])) }}"
                       class="w-full px-4 py-2.5 bg-white/[0.04] border border-apple-borderRim rounded-xl text-palette-light text-sm" />
            </div>

            <div class="pt-2">
                <button type="submit" class="px-6 py-3 rounded-full font-bold text-sm text-palette-dark bg-palette-light hover:bg-[#e5e5e5] transition-colors cursor-pointer">
                    Simpan Perubahan Profil
                </button>
            </div>
        </form>
    </div>
@endsection
