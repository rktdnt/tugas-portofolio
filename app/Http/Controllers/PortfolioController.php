<?php

namespace App\Http\Controllers;

use App\Models\Education;
use App\Models\Experience;
use App\Models\Profile;
use App\Models\Project;
use App\Models\Skill;
use Illuminate\View\View;

class PortfolioController extends Controller
{
    public function home(): View
    {
        $pribadi = Profile::current();
        $portofolio = Project::query()->ordered()->get();
        $featured = $portofolio->where('is_featured', true)->values();
        $pendidikan = Education::query()->ordered()->get();
        $spesialisasi = Skill::query()->category('spesialisasi')->ordered()->get();
        $metodologi = Skill::query()->category('metodologi')->ordered()->get();
        $pengalaman = Experience::query()->ordered()->get();

        return view('portfolio.home', [
            'pribadi' => $pribadi,
            'portofolio' => $portofolio,
            'featured' => $featured,
            'pendidikan' => $pendidikan,
            'spesialisasi' => $spesialisasi,
            'metodologi' => $metodologi,
            'pengalaman' => $pengalaman,
        ]);
    }

    public function projects(): View
    {
        return view('portfolio.projects', [
            'pribadi' => Profile::current(),
            'portofolio' => Project::query()->ordered()->get(),
        ]);
    }

    public function apiExplorer(): View
    {
        return view('portfolio.api-explorer', [
            'pribadi' => Profile::current(),
            'projects' => Project::query()->ordered()->get(),
        ]);
    }
}
