<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreContactMessageRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'nama' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:150'],
            'telepon' => ['nullable', 'string', 'max:50'],
            'provinsi' => ['nullable', 'string', 'max:20'],
            'kota' => ['nullable', 'string', 'max:20'],
            'kategori' => ['nullable', 'string', 'in:proyek,karir,diskusi'],
            'layanan' => ['nullable', 'string', 'in:backend,database,aosp,web,lainnya'],
            'pesan' => ['required', 'string', 'max:5000'],
            'persetujuan' => ['accepted'],
            'source' => ['nullable', 'string', 'in:home,contact'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'nama.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format email yang dimasukkan tidak valid.',
            'pesan.required' => 'Isi pesan wajib diisi.',
            'persetujuan.accepted' => 'Anda harus menyetujui penggunaan data formulir untuk komunikasi balasan.',
        ];
    }
}
