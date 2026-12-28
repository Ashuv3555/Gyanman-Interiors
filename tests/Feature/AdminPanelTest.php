<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminPanelTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    protected function admin(): User
    {
        return User::where('email', 'admin@gyanmaninteriors.com')->firstOrFail();
    }

    public function test_login_page_renders(): void
    {
        $this->get('/login')->assertStatus(200);
    }

    public function test_guest_is_redirected_from_admin(): void
    {
        $this->get('/admin')->assertRedirect('/login');
    }

    public function test_admin_can_access_dashboard(): void
    {
        $this->actingAs($this->admin())->get('/admin')->assertStatus(200);
    }

    public function test_admin_can_list_services(): void
    {
        $this->actingAs($this->admin())->get('/admin/services')->assertStatus(200);
    }

    public function test_admin_can_list_projects(): void
    {
        $this->actingAs($this->admin())->get('/admin/projects')->assertStatus(200);
    }

    public function test_admin_can_access_settings(): void
    {
        $admin = $this->admin();
        $this->actingAs($admin)->get('/admin/settings/brand')->assertStatus(200);
        $this->actingAs($admin)->get('/admin/settings/theme')->assertStatus(200);
        $this->actingAs($admin)->get('/admin/settings/whatsapp')->assertStatus(200);
        $this->actingAs($admin)->get('/admin/settings/navigation')->assertStatus(200);
    }

    public function test_admin_can_list_leads_and_content(): void
    {
        $admin = $this->admin();
        $this->actingAs($admin)->get('/admin/leads')->assertStatus(200);
        $this->actingAs($admin)->get('/admin/faqs')->assertStatus(200);
        $this->actingAs($admin)->get('/admin/packages')->assertStatus(200);
        $this->actingAs($admin)->get('/admin/phases')->assertStatus(200);
        $this->actingAs($admin)->get('/admin/categories')->assertStatus(200);
        $this->actingAs($admin)->get('/admin/testimonials')->assertStatus(200);
    }

    public function test_editor_cannot_access_settings(): void
    {
        $editor = User::create([
            'name' => 'Editor User',
            'email' => 'editor@test.com',
            'password' => bcrypt('password'),
            'role' => 'editor',
            'is_active' => true,
        ]);
        $this->actingAs($editor)->get('/admin/settings/brand')->assertStatus(403);
        // But editor can access content
        $this->actingAs($editor)->get('/admin/services')->assertStatus(200);
    }

    public function test_contact_form_returns_whatsapp_redirect(): void
    {
        $response = $this->postJson('/contact/submit', [
            'full_name' => 'Test User',
            'phone' => '9876543210',
            'city' => 'Mumbai',
            'property_type' => '3BHK Apartment',
            'budget_range' => '₹20–40 lakhs',
            'timeline' => '1–3 months',
            'notes' => 'Test',
        ]);

        $response->assertStatus(200);
        $response->assertJsonStructure(['success', 'redirect_url']);
        $this->assertStringContainsString('wa.me/919670309308', $response->json('redirect_url'));
    }

    public function test_contact_form_validates_required_fields(): void
    {
        $response = $this->postJson('/contact/submit', [
            'full_name' => '',
            'phone' => '123',
        ]);
        $response->assertStatus(422);
    }
}
