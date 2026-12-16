<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Models\Education;
use App\Models\Experience;
use App\Models\Profile;
use App\Models\Project;
use App\Models\Skill;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PortfolioApiController extends Controller
{
    public function summary(): JsonResponse
    {
        $profile = Profile::current();
        $projects = Project::query()->ordered()->get();
        $skills = Skill::query()->ordered()->get();
        $educations = Education::query()->ordered()->get();
        $experiences = Experience::query()->ordered()->get();

        return response()->json([
            'success' => true,
            'message' => 'Ringkasan data portofolio berhasil diambil.',
            'data' => [
                'profile' => $profile,
                'projects' => $projects,
                'skills' => $skills,
                'educations' => $educations,
                'experiences' => $experiences,
            ],
            'meta' => [
                'projects_count' => $projects->count(),
                'featured_projects_count' => $projects->where('is_featured', true)->count(),
                'skills_count' => $skills->count(),
                'educations_count' => $educations->count(),
                'experiences_count' => $experiences->count(),
            ],
        ]);
    }

    public function profile(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => 'Data profil berhasil diambil.',
            'data' => Profile::current(),
        ]);
    }

    public function projects(Request $request): JsonResponse
    {
        $query = Project::query()->ordered();

        if ($request->boolean('featured')) {
            $query->featured();
        }

        if ($kategori = $request->query('kategori')) {
            $query->where('kategori', $kategori);
        }

        if ($search = $request->query('search')) {
            $query->where(function ($q) use ($search): void {
                $q->where('nama', 'like', "%{$search}%")
                    ->orWhere('deskripsi', 'like', "%{$search}%")
                    ->orWhere('singkatan', 'like', "%{$search}%");
            });
        }

        $projects = $query->get();

        return response()->json([
            'success' => true,
            'message' => 'Daftar proyek berhasil diambil.',
            'data' => $projects,
            'meta' => [
                'total' => $projects->count(),
                'filters' => [
                    'featured' => $request->boolean('featured'),
                    'kategori' => $kategori,
                    'search' => $search,
                ],
            ],
        ]);
    }

    public function showProject(Project $project): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => 'Detail proyek berhasil diambil.',
            'data' => $project,
        ]);
    }

    public function skills(Request $request): JsonResponse
    {
        $query = Skill::query()->ordered();

        if ($kategori = $request->query('kategori')) {
            $query->category($kategori);
        }

        $skills = $query->get();

        return response()->json([
            'success' => true,
            'message' => 'Daftar skill berhasil diambil.',
            'data' => $skills,
            'meta' => [
                'total' => $skills->count(),
                'kategori' => $kategori,
            ],
        ]);
    }

    public function educations(): JsonResponse
    {
        $educations = Education::query()->ordered()->get();

        return response()->json([
            'success' => true,
            'message' => 'Daftar pendidikan berhasil diambil.',
            'data' => $educations,
            'meta' => [
                'total' => $educations->count(),
            ],
        ]);
    }

    public function experiences(): JsonResponse
    {
        $experiences = Experience::query()->ordered()->get();

        return response()->json([
            'success' => true,
            'message' => 'Daftar pengalaman berhasil diambil.',
            'data' => $experiences,
            'meta' => [
                'total' => $experiences->count(),
            ],
        ]);
    }

    public function storeContact(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:120'],
            'telepon' => ['nullable', 'string', 'max:40'],
            'kategori' => ['nullable', 'string', 'max:60'],
            'layanan' => ['nullable', 'string', 'max:60'],
            'pesan' => ['required', 'string', 'min:5', 'max:3000'],
        ]);

        $contact = ContactMessage::query()->create([
            'nama' => $validated['nama'],
            'email' => $validated['email'],
            'telepon' => ($validated['telepon'] ?? null) ?: null,
            'kategori' => $validated['kategori'] ?? 'diskusi',
            'layanan' => $validated['layanan'] ?? 'backend',
            'pesan' => $validated['pesan'],
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Pesan kontak berhasil dikirim dan disimpan.',
            'data' => $contact,
        ], 201);
    }
}
