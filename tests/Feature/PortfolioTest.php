<?php

namespace Tests\Feature;

use App\Models\ContactMessage;
use App\Models\Education;
use App\Models\Experience;
use App\Models\Profile;
use App\Models\Project;
use App\Models\Skill;
use Database\Seeders\PortfolioSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PortfolioTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_displays_seeded_portfolio_data(): void
    {
        $this->seed(PortfolioSeeder::class);

        $response = $this->get(route('home'));

        $response->assertSuccessful();
        $response->assertSee('Raya Mahardika Ibrahim');
        $response->assertSee('Sistem Manajemen Event HIMTI');
        $response->assertSee('Halcyon Project (AOSP ROM)');
        $response->assertSee('Universitas Paramadina');
        $response->assertSee('Research and Technology Department');
    }

    public function test_projects_page_displays_all_projects_and_features(): void
    {
        $this->seed(PortfolioSeeder::class);

        $response = $this->get(route('projects.index'));

        $response->assertSuccessful();
        $response->assertSee('Matriks Spesifikasi Proyek');
        $response->assertSee('LKS ITNSA Jakarta Timur');
        $response->assertSee('Konfigurasi routing dinamis BGP dan OSPF.');
    }

    public function test_contact_page_renders_successfully(): void
    {
        Profile::factory()->create(['nama' => 'Raya Tester']);

        $response = $this->get(route('contact.create'));

        $response->assertSuccessful();
        $response->assertSee('Raya Tester');
        $response->assertSee('Formulir Pesan');
    }

    public function test_contact_form_stores_message_and_redirects_to_contact_page(): void
    {
        $payload = [
            'nama' => 'Budi Pratama',
            'email' => 'budi@example.com',
            'telepon' => '+62 812-3456-7890',
            'kategori' => 'proyek',
            'layanan' => 'backend',
            'pesan' => 'Halo, saya tertarik kolaborasi proyek Laravel.',
            'persetujuan' => '1',
            'source' => 'contact',
        ];

        $response = $this->post(route('contact.store'), $payload);

        $response->assertRedirect(route('contact.create'));
        $response->assertSessionHas('contact_success');

        $this->assertDatabaseHas('tbl_kontak', [
            'nama' => 'Budi Pratama',
            'email' => 'budi@example.com',
            'kategori' => 'proyek',
            'layanan' => 'backend',
        ]);
        $this->assertSame(1, ContactMessage::query()->count());
    }

    public function test_contact_form_from_home_redirects_back_to_home_contact_section(): void
    {
        $payload = [
            'nama' => 'Siti Aminah',
            'email' => 'siti@example.com',
            'kategori' => 'karir',
            'layanan' => 'web',
            'pesan' => 'Tawaran magang backend engineer.',
            'persetujuan' => '1',
            'source' => 'home',
        ];

        $response = $this->post(route('contact.store'), $payload);

        $response->assertRedirect(route('home').'#kontak');
        $response->assertSessionHas('contact_success');
    }

    public function test_contact_form_validates_required_fields_and_email(): void
    {
        $response = $this->from(route('contact.create'))->post(route('contact.store'), [
            'nama' => '',
            'email' => 'not-an-email',
            'pesan' => '',
        ]);

        $response->assertRedirect(route('contact.create'));
        $response->assertSessionHasErrors(['nama', 'email', 'pesan', 'persetujuan']);
        $this->assertSame(0, ContactMessage::query()->count());
    }

    public function test_legacy_php_routes_redirect_to_laravel_routes(): void
    {
        $this->get('/index.php')->assertRedirect('/');
        $this->get('/proyek.php')->assertRedirect('/proyek');
        $this->get('/kontak.php')->assertRedirect('/kontak');
    }

    public function test_portfolio_models_support_factories_and_scopes(): void
    {
        Project::factory()->create(['is_featured' => true, 'urutan' => 2]);
        Project::factory()->create(['is_featured' => false, 'urutan' => 1]);
        Education::factory()->create(['urutan' => 1]);
        Experience::factory()->create(['urutan' => 1]);
        Skill::factory()->create(['kategori' => 'spesialisasi', 'urutan' => 1]);
        Skill::factory()->create(['kategori' => 'metodologi', 'urutan' => 1]);

        $this->assertCount(1, Project::query()->featured()->get());
        $this->assertCount(1, Skill::query()->category('spesialisasi')->get());
        $this->assertCount(1, Skill::query()->category('metodologi')->get());
    }
}
