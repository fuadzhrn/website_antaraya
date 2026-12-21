<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

/** Website tanpa formulir: inbox tidak bisa diakses, tetapi datanya disimpan. */
class InboxDisabledTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        $admin = User::factory()->create();
        $admin->forceFill(['role' => 'admin', 'is_active' => true])->save();

        return $admin;
    }

    public function test_public_form_route_is_gone(): void
    {
        $this->post('/konsultasi')->assertNotFound();
        $this->get('/konsultasi')->assertNotFound();
    }

    public function test_admin_inbox_routes_are_gone_for_guests_and_admins(): void
    {
        $this->get('/admin/messages')->assertNotFound();

        $this->actingAs($this->admin());
        $this->get('/admin/messages')->assertNotFound();
        $this->get('/admin/messages/1')->assertNotFound();
        $this->delete('/admin/messages/1')->assertNotFound();
    }

    public function test_every_admin_page_opens_without_inbox_links(): void
    {
        $this->seed();
        $this->actingAs($this->admin());

        foreach (['/admin', '/admin/pages', '/admin/media', '/admin/media/create', '/admin/seo', '/admin/seo/home', '/admin/settings', '/admin/profile'] as $path) {
            $this->get($path)->assertOk()->assertDontSee('Pesan Masuk')->assertDontSee('pesan baru');
        }
    }

    public function test_the_table_is_kept(): void
    {
        $this->assertTrue(Schema::hasTable('contact_messages'));
    }
}
