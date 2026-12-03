<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateProfileRequest;
use App\Models\Profile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\File;
use Illuminate\View\View;

class AdminProfileController extends Controller
{
    public function edit(): View
    {
        return view('admin.profile.edit', [
            'profile' => Profile::current(),
        ]);
    }

    public function update(UpdateProfileRequest $request): RedirectResponse
    {
        $attributes = $request->toProfileAttributes();

        if ($request->hasFile('avatar_file')) {
            $uploadDir = public_path('uploads');
            if (! File::exists($uploadDir)) {
                File::makeDirectory($uploadDir, 0755, true);
            }

            $file = $request->file('avatar_file');
            $filename = 'avatar-'.time().'.'.$file->getClientOriginalExtension();
            $file->move($uploadDir, $filename);
            $attributes['avatar'] = 'uploads/'.$filename;
        }

        $profile = Profile::query()->first();
        if ($profile) {
            $profile->update($attributes);
        } else {
            Profile::query()->create($attributes);
        }

        return redirect()->route('admin.profile.edit')->with('success', 'Profil pribadi berhasil diperbarui.');
    }
}
