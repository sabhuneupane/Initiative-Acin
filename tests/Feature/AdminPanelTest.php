<?php

namespace Tests\Feature;

use App\Models\Inquiry;
use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminPanelTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['is_admin' => true]);
    }

    public function test_guests_cannot_access_admin(): void
    {
        $this->get('/admin')->assertRedirect('/login');
    }

    public function test_non_admin_users_cannot_access_admin(): void
    {
        $this->actingAs(User::factory()->create(['is_admin' => false]))
            ->get('/admin')->assertForbidden();
    }

    public function test_admin_can_view_dashboard(): void
    {
        $this->actingAs($this->admin())
            ->get('/admin')
            ->assertOk()
            ->assertSee('Admin Dashboard');
    }

    public function test_admin_can_create_edit_and_delete_a_service(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->post('/admin/services', [
            'name' => 'Test Service',
            'description' => 'A service created in a test.',
            'published' => '1',
            'sort_order' => 1,
        ])->assertRedirect(route('admin.services.index'));

        $service = Service::where('name', 'Test Service')->firstOrFail();
        $this->assertSame('test-service', $service->slug);

        $this->actingAs($admin)->put('/admin/services/'.$service->id, [
            'name' => 'Renamed Service',
            'description' => 'Updated.',
            'published' => '1',
            'sort_order' => 2,
        ])->assertRedirect(route('admin.services.index'));
        $this->assertDatabaseHas('services', ['name' => 'Renamed Service']);

        $this->actingAs($admin)->delete('/admin/services/'.$service->id)
            ->assertRedirect(route('admin.services.index'));
        $this->assertSoftDeleted('services', ['id' => $service->id]);
    }

    public function test_contact_form_creates_an_inquiry(): void
    {
        $this->post('/contact', [
            'name' => 'Test Visitor',
            'organization' => 'Example Municipality',
            'email' => 'visitor@example.com',
            'phone' => '9800000000',
            'subject' => 'Periodic plan',
            'service' => 'Development Planning',
            'message' => 'We would like support with our periodic plan.',
        ])->assertSessionHas('success');

        $inquiry = Inquiry::firstOrFail();
        $this->assertSame('new', $inquiry->status);
        $this->assertNotEmpty($inquiry->reference_number);

        $this->actingAs($this->admin())
            ->get('/admin/inquiries')
            ->assertOk()
            ->assertSee('Periodic plan');
    }

    public function test_public_pages_load_with_seeded_content(): void
    {
        $this->seed();

        foreach (['/', '/about', '/services', '/sectors', '/projects', '/clients', '/team', '/publications', '/news', '/gallery', '/contact'] as $path) {
            $this->get($path)->assertOk();
        }

        $this->get('/services')->assertSee('Research and Studies');
        $this->get('/team')->assertSee('Sabhyata Neupane');
    }
}
