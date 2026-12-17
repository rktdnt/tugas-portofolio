<?php

namespace App\Http\Controllers;

use App\Models\Education;
use App\Models\Experience;
use App\Models\Profile;
use App\Models\Project;
use App\Models\Skill;
use Illuminate\Support\Facades\Http;
use Illuminate\View\View;
use Throwable;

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

        $cuaca = $this->fetchJakartaWeather();

        return view('portfolio.home', [
            'pribadi' => $pribadi,
            'portofolio' => $portofolio,
            'featured' => $featured,
            'pendidikan' => $pendidikan,
            'spesialisasi' => $spesialisasi,
            'metodologi' => $metodologi,
            'pengalaman' => $pengalaman,
            'cuaca' => $cuaca,
        ]);
    }

    /**
     * @return array{temperature: float|int|null, wind_speed: float|int|null}|null
     */
    private function fetchJakartaWeather(): ?array
    {
        try {
            $response = Http::timeout(4)->get('https://api.open-meteo.com/v1/forecast', [
                'latitude' => -6.21,
                'longitude' => 106.85,
                'current' => 'temperature_2m,wind_speed_10m',
            ]);

            if (! $response->successful()) {
                return null;
            }

            $temperature = $response->json('current.temperature_2m');
            if ($temperature === null) {
                return null;
            }

            return [
                'temperature' => $temperature,
                'wind_speed' => $response->json('current.wind_speed_10m'),
            ];
        } catch (Throwable) {
            return null;
        }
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
