<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminSocialLinksTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_review_user_social_links_read_only(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        User::factory()->create([
            'name' => 'Amina User',
            'email' => 'amina@example.com',
            'social_tiktok' => 'https://www.tiktok.com/@amina',
            'social_instagram' => 'https://www.instagram.com/amina',
        ]);

        $this->actingAs($admin)
            ->get('/admin/social-links')
            ->assertOk()
            ->assertSee('Amina User')
            ->assertSee('https://www.tiktok.com/@amina')
            ->assertSee('https://www.instagram.com/amina')
            ->assertDontSee('Add a social media link')
            ->assertDontSee('Remove link');
    }

    public function test_admin_cannot_add_or_edit_user_social_links(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->post('/admin/social-links', [
                'platform' => 'LinkedIn',
                'url' => 'https://www.linkedin.com/company/shaqoyar',
            ])
            ->assertStatus(405);
    }

    public function test_non_admin_users_cannot_review_social_links(): void
    {
        $this->actingAs(User::factory()->create())
            ->get('/admin/social-links')
            ->assertForbidden();
    }
}
