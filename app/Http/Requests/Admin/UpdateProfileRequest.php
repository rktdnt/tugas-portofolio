<?php

namespace App\Http\Requests\Admin;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'nama' => ['required', 'string', 'max:150'],
            'tagline' => ['required', 'string', 'max:200'],
            'domisili' => ['required', 'string', 'max:100'],
            'status_kerja' => ['nullable', 'string', 'max:500'],
            'email' => ['required', 'email', 'max:100'],
            'github_url' => ['nullable', 'url', 'max:255'],
            'linkedin_url' => ['nullable', 'url', 'max:255'],
            'website_url' => ['nullable', 'url', 'max:255'],
            'bio_ringkas' => ['nullable', 'string', 'max:2000'],
            'bio_lengkap_text' => ['nullable', 'string', 'max:5000'],
            'badges_text' => ['nullable', 'string', 'max:1000'],
            'avatar' => ['nullable', 'string', 'max:255'],
            'avatar_file' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,svg', 'max:2048'],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function toProfileAttributes(): array
    {
        $validated = $this->validated();

        $bioParagraphs = array_values(array_filter(
            array_map('trim', preg_split('/\r\n|\r|\n/', $validated['bio_lengkap_text'] ?? '') ?: []),
            static fn (string $line): bool => $line !== ''
        ));

        $badges = array_values(array_filter(
            array_map('trim', preg_split('/[,\r\n]+/', $validated['badges_text'] ?? '') ?: []),
            static fn (string $badge): bool => $badge !== ''
        ));

        return [
            'nama' => $validated['nama'],
            'tagline' => $validated['tagline'],
            'domisili' => $validated['domisili'],
            'status_kerja' => $validated['status_kerja'] ?? null,
            'email' => $validated['email'],
            'github_url' => $validated['github_url'] ?? null,
            'linkedin_url' => $validated['linkedin_url'] ?? null,
            'website_url' => $validated['website_url'] ?? null,
            'bio_ringkas' => $validated['bio_ringkas'] ?? null,
            'bio_lengkap' => $bioParagraphs,
            'badges' => $badges,
            'avatar' => ($validated['avatar'] ?? null) ?: 'avatar.png',
        ];
    }
}
