<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Project;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PortfolioPagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_home_page_loads_successfully_with_projects(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('M. Rakha Mughits Wijaya');
        $response->assertSee('Full-Stack Web Developer');
        $response->assertSee('BeritaBandungRaya.com');
    }

    public function test_about_page_loads_successfully(): void
    {
        $response = $this->get('/about');

        $response->assertStatus(200);
        $response->assertSee('STMIK Mardira Indonesia');
        $response->assertSee('Teknik Informatika');
    }

    public function test_skills_page_loads_successfully(): void
    {
        $response = $this->get('/skills');

        $response->assertStatus(200);
        $response->assertSee('Laravel');
        $response->assertSee('Tailwind CSS');
        $response->assertSee('Nginx');
    }

    public function test_projects_index_loads_with_all_nine_projects(): void
    {
        $response = $this->get('/projects');

        $response->assertStatus(200);
        $response->assertSee('BeritaBandungRaya.com');
        $response->assertSee('Ekbisindo.com');
        $response->assertSee('JurnalIndonesiaUpdate.com');
        $response->assertSee('LiputanBandung.com');
        $response->assertSee('DestinasiBandung.co.id');
        $response->assertSee('Inspira.tv');
        $response->assertSee('Sentragaruda.id');
        $response->assertSee('Petikhasil.id');
        $response->assertSee('System-Sentragaruda.id');
    }

    public function test_project_case_study_detail_page_loads(): void
    {
        $response = $this->get('/projects/beritabandungraya-com');

        $response->assertStatus(200);
        $response->assertSee('BeritaBandungRaya.com');
        $response->assertSee('Web & Infrastructure Administrator');
        $response->assertSee('Back to Projects');
        $response->assertSee('Project Overview');
    }

    public function test_experience_and_education_page_loads(): void
    {
        $response = $this->get('/experience');

        $response->assertStatus(200);
        $response->assertSee('Berita Bandung Raya');
        $response->assertSee('Inspira TV');
        $response->assertSee('STMIK Mardira Indonesia');
    }

    public function test_contact_page_loads(): void
    {
        $response = $this->get('/contact');

        $response->assertStatus(200);
        $response->assertSee('Kirim Pesan');
    }

    public function test_visitor_can_submit_contact_message(): void
    {
        $response = $this->post('/contact', [
            'name' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'subject' => 'Tawaran Proyek Website',
            'message' => 'Halo Rakha, kami tertarik untuk mendiskusikan pembuatan sistem web portal berita.',
        ]);

        $response->assertRedirect('/contact');
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('messages', [
            'email' => 'budi@example.com',
            'name' => 'Budi Santoso',
        ]);
    }

    public function test_sitemap_returns_valid_xml(): void
    {
        $response = $this->get('/sitemap.xml');

        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'text/xml; charset=UTF-8');
        $response->assertSee('beritabandungraya-com');
    }
}
