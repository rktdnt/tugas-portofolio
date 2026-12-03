<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SaveEducationRequest;
use App\Models\Education;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AdminEducationController extends Controller
{
    public function index(): View
    {
        return view('admin.educations.index', [
            'educations' => Education::query()->ordered()->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.educations.form', [
            'education' => new Education(['urutan' => 1]),
            'isEdit' => false,
        ]);
    }

    public function store(SaveEducationRequest $request): RedirectResponse
    {
        Education::query()->create([
            ...$request->validated(),
            'urutan' => (int) ($request->input('urutan') ?? 0),
        ]);

        return redirect()->route('admin.educations.index')->with('success', 'Riwayat pendidikan berhasil ditambahkan.');
    }

    public function edit(Education $education): View
    {
        return view('admin.educations.form', [
            'education' => $education,
            'isEdit' => true,
        ]);
    }

    public function update(SaveEducationRequest $request, Education $education): RedirectResponse
    {
        $education->update([
            ...$request->validated(),
            'urutan' => (int) ($request->input('urutan') ?? 0),
        ]);

        return redirect()->route('admin.educations.index')->with('success', 'Riwayat pendidikan berhasil diperbarui.');
    }

    public function destroy(Education $education): RedirectResponse
    {
        $education->delete();

        return redirect()->route('admin.educations.index')->with('success', 'Riwayat pendidikan berhasil dihapus.');
    }
}
