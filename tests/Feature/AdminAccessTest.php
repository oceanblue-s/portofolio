<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAccessTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_guests_are_redirected_from_admin(): void
    {
        $response = $this->get('/admin');

        $response->assertRedirect('/login');
    }

    public function test_non_admin_users_cannot_access_admin(): void
    {
        $user = User::factory()->create(['is_admin' => false]);

        $response = $this->actingAs($user)->get('/admin');

        $response->assertStatus(403);
    }

    public function test_admin_user_can_access_dashboard(): void
    {
        $admin = User::where('email', 'admin@rakhawijaya.dev')->first();

        $response = $this->actingAs($admin)->get('/admin');

        $response->assertStatus(200);
        $response->assertSee('CMS Control Panel');
        $response->assertSee('Total Proyek');
    }

    public function test_admin_can_view_projects_list(): void
    {
        $admin = User::where('email', 'admin@rakhawijaya.dev')->first();

        $response = $this->actingAs($admin)->get('/admin/projects');

        $response->assertStatus(200);
        $response->assertSee('BeritaBandungRaya.com');
        $response->assertSee('Ekbisindo.com');
    }

    public function test_admin_can_create_new_project(): void
    {
        $admin = User::where('email', 'admin@rakhawijaya.dev')->first();
        $category = Category::first();

        $response = $this->actingAs($admin)->post('/admin/projects', [
            'title' => 'PortalInovasi.id',
            'slug' => 'portalinovasi-id',
            'category_id' => $category->id,
            'role' => 'Lead Web Developer',
            'website_url' => 'https://portalinovasi.id',
            'short_description' => 'Platform inovasi digital untuk akselerasi ekosistem teknologi.',
            'description' => 'Deskripsi lengkap platform inovasi.',
            'sort_order' => 10,
            'published' => 1,
            'featured' => 0,
        ]);

        $response->assertRedirect('/admin/projects');
        $this->assertDatabaseHas('projects', [
            'slug' => 'portalinovasi-id',
            'title' => 'PortalInovasi.id',
        ]);
    }
}
