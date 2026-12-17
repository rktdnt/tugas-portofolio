<?php

namespace Tests\Feature;

use App\Models\Education;
use App\Models\Experience;
use App\Models\Profile;
use App\Models\Project;
use App\Models\Skill;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class PortfolioApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_api_portfolio_summary_returns_expected_structure(): void
    {
        Profile::factory()->create();
        Project::factory()->count(2)->create(['is_featured' => true]);
        Skill::factory()->count(2)->create(['kategori' => 'spesialisasi']);
        Education::factory()->create();
        Experience::factory()->create();

        $response = $this->getJson('/api/portfolio');

        $response->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonStructure([
                'success',
                'message',
                'data' => ['profile', 'projects', 'skills', 'educations', 'experiences'],
                'meta' => [
                    'projects_count',
                    'featured_projects_count',
                    'skills_count',
                    'educations_count',
                    'experiences_count',
                ],
            ]);
    }

    public function test_api_profile_returns_profile_data(): void
    {
        Profile::factory()->create(['nama' => 'Raya Mahardika']);

        $this->getJson('/api/profile')
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.nama', 'Raya Mahardika');
    }

    public function test_api_projects_supports_filters_and_detail(): void
    {
        $featured = Project::factory()->create([
            'nama' => 'Halcyon API',
            'kategori' => 'Backend',
            'is_featured' => true,
        ]);
        Project::factory()->create([
            'nama' => 'UI Kit',
            'kategori' => 'Frontend',
            'is_featured' => false,
        ]);

        $this->getJson('/api/projects?featured=1&kategori=Backend&search=Halcyon')
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('meta.total', 1)
            ->assertJsonPath('data.0.nama', 'Halcyon API');

        $this->getJson('/api/projects/'.$featured->id)
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.id', $featured->id);
    }

    public function test_api_skills_educations_and_experiences_endpoints(): void
    {
        Skill::factory()->create(['kategori' => 'spesialisasi', 'judul' => 'Laravel']);
        Skill::factory()->create(['kategori' => 'metodologi', 'judul' => 'TDD']);
        Education::factory()->create();
        Experience::factory()->create();

        $this->getJson('/api/skills?kategori=spesialisasi')
            ->assertOk()
            ->assertJsonPath('meta.total', 1);

        $this->getJson('/api/educations')
            ->assertOk()
            ->assertJsonPath('meta.total', 1);

        $this->getJson('/api/experiences')
            ->assertOk()
            ->assertJsonPath('meta.total', 1);
    }

    public function test_api_contact_validates_and_stores_message(): void
    {
        $this->postJson('/api/contact', [])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['nama', 'email', 'pesan']);

        $this->postJson('/api/contact', [
            'nama' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'pesan' => 'Halo, ingin berdiskusi tentang implementasi API.',
        ])
            ->assertStatus(201)
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.nama', 'Budi Santoso');

        $this->assertDatabaseHas('tbl_kontak', [
            'email' => 'budi@example.com',
        ]);
    }

    public function test_api_explorer_page_is_accessible(): void
    {
        $this->get('/api-explorer')
            ->assertOk()
            ->assertSee('Portfolio API Explorer');
    }

    public function test_home_page_displays_weather_banner_and_handles_offline_fallback(): void
    {
        Profile::factory()->create();

        Http::fake([
            'api.open-meteo.com/*' => Http::sequence()
                ->push([
                    'current' => [
                        'temperature_2m' => 31.4,
                        'wind_speed_10m' => 11.2,
                    ],
                ], 200)
                ->push([], 500),
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('Cuaca Jakarta saat ini:')
            ->assertSee('31.4');

        $this->get('/')
            ->assertOk()
            ->assertSee('Cuaca Jakarta: Mode offline');
    }

    public function test_contact_page_and_wilayah_cities_endpoint_work_with_fallback(): void
    {
        Profile::factory()->create();

        Http::fake([
            'emsifa.github.io/api-wilayah-indonesia/api/provinces.json' => Http::response([
                ['id' => '31', 'name' => 'DKI JAKARTA'],
            ], 200),
            'emsifa.github.io/api-wilayah-indonesia/api/regencies/31.json' => Http::sequence()
                ->push([
                    ['id' => '3171', 'name' => 'KOTA JAKARTA SELATAN'],
                ], 200)
                ->push([], 500),
        ]);

        $this->get('/kontak')
            ->assertOk()
            ->assertSee('DKI JAKARTA');

        $this->getJson('/wilayah/kota/31')
            ->assertOk()
            ->assertJsonPath('0.name', 'KOTA JAKARTA SELATAN');

        $this->getJson('/wilayah/kota/31')
            ->assertOk()
            ->assertExactJson([]);
    }
}
