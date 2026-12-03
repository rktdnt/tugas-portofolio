<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SaveSkillRequest;
use App\Models\Skill;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AdminSkillController extends Controller
{
    public function index(): View
    {
        return view('admin.skills.index', [
            'skills' => Skill::query()->orderBy('kategori')->ordered()->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.skills.form', [
            'skill' => new Skill([
                'kategori' => 'spesialisasi',
                'urutan' => 1,
            ]),
            'isEdit' => false,
        ]);
    }

    public function store(SaveSkillRequest $request): RedirectResponse
    {
        Skill::query()->create([
            ...$request->validated(),
            'urutan' => (int) ($request->input('urutan') ?? 0),
        ]);

        return redirect()->route('admin.skills.index')->with('success', 'Skill / metodologi berhasil ditambahkan.');
    }

    public function edit(Skill $skill): View
    {
        return view('admin.skills.form', [
            'skill' => $skill,
            'isEdit' => true,
        ]);
    }

    public function update(SaveSkillRequest $request, Skill $skill): RedirectResponse
    {
        $skill->update([
            ...$request->validated(),
            'urutan' => (int) ($request->input('urutan') ?? 0),
        ]);

        return redirect()->route('admin.skills.index')->with('success', 'Skill / metodologi berhasil diperbarui.');
    }

    public function destroy(Skill $skill): RedirectResponse
    {
        $skill->delete();

        return redirect()->route('admin.skills.index')->with('success', 'Skill / metodologi berhasil dihapus.');
    }
}
