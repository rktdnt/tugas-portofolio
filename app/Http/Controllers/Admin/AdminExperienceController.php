<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SaveExperienceRequest;
use App\Models\Experience;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AdminExperienceController extends Controller
{
    public function index(): View
    {
        return view('admin.experiences.index', [
            'experiences' => Experience::query()->ordered()->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.experiences.form', [
            'experience' => new Experience(['urutan' => 1]),
            'isEdit' => false,
        ]);
    }

    public function store(SaveExperienceRequest $request): RedirectResponse
    {
        Experience::query()->create([
            ...$request->validated(),
            'urutan' => (int) ($request->input('urutan') ?? 0),
        ]);

        return redirect()->route('admin.experiences.index')->with('success', 'Pengalaman / organisasi berhasil ditambahkan.');
    }

    public function edit(Experience $experience): View
    {
        return view('admin.experiences.form', [
            'experience' => $experience,
            'isEdit' => true,
        ]);
    }

    public function update(SaveExperienceRequest $request, Experience $experience): RedirectResponse
    {
        $experience->update([
            ...$request->validated(),
            'urutan' => (int) ($request->input('urutan') ?? 0),
        ]);

        return redirect()->route('admin.experiences.index')->with('success', 'Pengalaman / organisasi berhasil diperbarui.');
    }

    public function destroy(Experience $experience): RedirectResponse
    {
        $experience->delete();

        return redirect()->route('admin.experiences.index')->with('success', 'Pengalaman / organisasi berhasil dihapus.');
    }
}
