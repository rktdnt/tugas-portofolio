<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreContactMessageRequest;
use App\Models\ContactMessage;
use App\Models\Profile;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function create(): View
    {
        return view('portfolio.contact', [
            'pribadi' => Profile::current(),
            'provinsi' => WilayahController::fetchProvinces(),
        ]);
    }

    public function store(StoreContactMessageRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $contact = ContactMessage::query()->create([
            'nama' => $validated['nama'],
            'email' => $validated['email'],
            'telepon' => ($validated['telepon'] ?? null) ?: null,
            'kategori' => $validated['kategori'] ?? 'diskusi',
            'layanan' => $validated['layanan'] ?? 'backend',
            'pesan' => $validated['pesan'],
        ]);

        $redirectTo = $request->input('source') === 'home'
            ? route('home').'#kontak'
            : route('contact.create');

        return redirect($redirectTo)->with(
            'contact_success',
            'Terima kasih, '.$contact->nama.'! Pesan Anda telah berhasil tersimpan ke basis data.'
        );
    }
}
