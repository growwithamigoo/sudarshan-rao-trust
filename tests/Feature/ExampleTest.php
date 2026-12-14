<?php

namespace Tests\Feature;

use App\Models\PageSection;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_public_pages_return_200_ok(): void
    {
        $routes = ['/', '/about', '/founder', '/initiatives', '/events', '/gallery', '/donate', '/contact'];

        foreach ($routes as $route) {
            $response = $this->get($route);
            $response->assertStatus(200);
        }
    }

    public function test_contact_form_submission(): void
    {
        $response = $this->post('/contact', [
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'phone' => '+91 9999999999',
            'subject' => 'Volunteering Query',
            'message' => 'I would love to help out.',
        ]);

        $response->assertSessionHas('success');
        $this->assertDatabaseHas('contact_messages', [
            'email' => 'john@example.com',
        ]);
    }

    public function test_volunteer_form_submission(): void
    {
        $response = $this->post('/volunteer', [
            'name' => 'Sara Smith',
            'email' => 'sara@example.com',
            'phone' => '+91 8888888888',
            'interests' => 'healthcare',
            'message' => 'Nursing student eager to volunteer.',
        ]);

        $response->assertSessionHas('success');
        $this->assertDatabaseHas('volunteer_submissions', [
            'email' => 'sara@example.com',
        ]);
    }

    public function test_admin_authentication_and_dashboard_access(): void
    {
        $user = User::first();

        $response = $this->post('/admin/login', [
            'email' => $user->email,
            'password' => 'admin123',
        ]);

        $response->assertRedirect('/admin');
        $this->assertAuthenticatedAs($user);

        // Access dashboard
        $dashboardResponse = $this->actingAs($user)->get('/admin');
        $dashboardResponse->assertStatus(200);
    }

    public function test_admin_can_update_page_section(): void
    {
        $user = User::first();
        $hero = PageSection::where('page_slug', 'home')->where('section_key', 'hero')->first();

        $response = $this->actingAs($user)->put("/admin/pages/section/{$hero->id}", [
            'badge' => 'Updated Badge Test',
            'title' => 'Updated Hero Title Test',
            'subtitle' => 'Updated Subtitle Test',
            'button_text' => 'Donate Now',
            'button_url' => '/donate',
            'is_active' => '1',
        ]);

        $response->assertRedirect('/admin/pages/home');

        $this->assertDatabaseHas('page_sections', [
            'id' => $hero->id,
            'badge' => 'Updated Badge Test',
            'title' => 'Updated Hero Title Test',
        ]);

        // Check that updated section renders on public home page
        $publicResponse = $this->get('/');
        $publicResponse->assertSee('Updated Hero Title Test');
        $publicResponse->assertSee('Updated Badge Test');
    }
}
