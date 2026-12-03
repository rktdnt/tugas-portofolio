<?php

namespace Tests\Feature;

use App\Models\ContactMessage;
use App\Models\Education;
use App\Models\Experience;
use App\Models\Profile;
use App\Models\Project;
use App\Models\Skill;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminControlPanelTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_admin_login(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('admin.login'));
    }

    public function test_admin_can_login_and_logout(): void
    {
        $admin = User::factory()->create([
            'email' => 'admin@rypl.my.id',
            'password' => Hash::make('password123'),
        ]);

        $this->post(route('admin.login.submit'), [
            'email' => 'admin@rypl.my.id',
            'password' => 'wrong-password',
        ])->assertSessionHasErrors('email');

        $this->post(route('admin.login.submit'), [
            'email' => 'admin@rypl.my.id',
            'password' => 'password123',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($admin);

        $this->post(route('admin.logout'))->assertRedirect(route('admin.login'));
        $this->assertGuest();
    }

    public function test_authenticated_admin_can_view_dashboard_and_update_profile(): void
    {
        $admin = User::factory()->create();
        Profile::factory()->create(['nama' => 'Nama Lama']);

        $this->actingAs($admin)->get(route('admin.dashboard'))->assertSuccessful();

        $this->actingAs($admin)->put(route('admin.profile.update'), [
            'nama' => 'Raya Mahardika Ibrahim',
            'tagline' => 'Software Engineer',
            'domisili' => 'Jakarta, ID',
            'email' => 'raya@example.com',
            'status_kerja' => 'Available',
            'bio_ringkas' => 'Ringkas',
            'bio_lengkap_text' => "Paragraf 1\nParagraf 2",
            'badges_text' => '# Laravel, # AOSP',
        ])->assertRedirect(route('admin.profile.edit'));

        $this->assertDatabaseHas('tbl_data_pribadi', [
            'nama' => 'Raya Mahardika Ibrahim',
            'email' => 'raya@example.com',
        ]);
    }

    public function test_authenticated_admin_can_crud_projects_skills_educations_and_experiences(): void
    {
        $admin = User::factory()->create();

        // Project CRUD
        $this->actingAs($admin)->post(route('admin.projects.store'), [
            'nama' => 'Project Baru',
            'singkatan' => 'PB',
            'kategori' => 'Web App',
            'status' => 'Aktif',
            'urutan' => 1,
            'is_featured' => '1',
            'teknologi_text' => 'Laravel, Tailwind',
            'fitur_kunci_text' => "Fitur 1\nFitur 2",
        ])->assertRedirect(route('admin.projects.index'));

        $project = Project::query()->firstOrFail();
        $this->actingAs($admin)->put(route('admin.projects.update', $project), [
            'nama' => 'Project Update',
            'singkatan' => 'PU',
            'kategori' => 'Web App',
            'status' => 'Selesai',
            'urutan' => 2,
        ])->assertRedirect(route('admin.projects.index'));
        $this->assertDatabaseHas('tbl_portofolio', ['nama' => 'Project Update']);
        $this->actingAs($admin)->delete(route('admin.projects.destroy', $project))->assertRedirect(route('admin.projects.index'));
        $this->assertDatabaseCount('tbl_portofolio', 0);

        // Skill CRUD
        $this->actingAs($admin)->post(route('admin.skills.store'), [
            'kategori' => 'spesialisasi',
            'judul' => 'Backend',
            'detail' => 'Laravel, PHP',
            'urutan' => 1,
        ])->assertRedirect(route('admin.skills.index'));
        $skill = Skill::query()->firstOrFail();
        $this->actingAs($admin)->put(route('admin.skills.update', $skill), [
            'kategori' => 'metodologi',
            'judul' => 'Testing',
            'detail' => 'PHPUnit',
            'urutan' => 2,
        ])->assertRedirect(route('admin.skills.index'));
        $this->actingAs($admin)->delete(route('admin.skills.destroy', $skill))->assertRedirect(route('admin.skills.index'));
        $this->assertDatabaseCount('tbl_skill', 0);

        // Education CRUD
        $this->actingAs($admin)->post(route('admin.educations.store'), [
            'jurusan' => 'Teknik Informatika',
            'instansi' => 'Universitas Paramadina',
            'periode' => '2025 - Sekarang',
            'urutan' => 1,
        ])->assertRedirect(route('admin.educations.index'));
        $education = Education::query()->firstOrFail();
        $this->actingAs($admin)->delete(route('admin.educations.destroy', $education))->assertRedirect(route('admin.educations.index'));
        $this->assertDatabaseCount('tbl_pendidikan', 0);

        // Experience CRUD
        $this->actingAs($admin)->post(route('admin.experiences.store'), [
            'posisi' => 'Backend Dev',
            'instansi' => 'HIMTI',
            'periode' => '2026',
            'urutan' => 1,
        ])->assertRedirect(route('admin.experiences.index'));
        $experience = Experience::query()->firstOrFail();
        $this->actingAs($admin)->delete(route('admin.experiences.destroy', $experience))->assertRedirect(route('admin.experiences.index'));
        $this->assertDatabaseCount('tbl_pengalaman', 0);
    }

    public function test_authenticated_admin_can_read_toggle_and_delete_contact_messages(): void
    {
        $admin = User::factory()->create();
        $message = ContactMessage::factory()->create(['is_read' => false]);

        $this->actingAs($admin)->get(route('admin.messages.show', $message))->assertSuccessful();
        $this->assertTrue($message->fresh()->is_read);

        $this->actingAs($admin)->patch(route('admin.messages.toggle-read', $message))->assertRedirect();
        $this->assertFalse($message->fresh()->is_read);

        $this->actingAs($admin)->delete(route('admin.messages.destroy', $message))->assertRedirect(route('admin.messages.index'));
        $this->assertDatabaseCount('tbl_kontak', 0);
    }
}
