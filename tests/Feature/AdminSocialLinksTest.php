<?php

namespace Tests\Feature;

use App\Models\SocialLink;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminSocialLinksTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_add_a_social_media_link(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->get('/admin/social-links')
            ->assertOk()
            ->assertSee('Add a social media link')
            ->assertSee('Managed links')
            ->assertSee('Remove link')
            ->assertSee('Instagram')
            ->assertSee('TikTok')
            ->assertSee('Facebook')
            ->assertSee('YouTube')
            ->assertSee('social-platform-options', false);

        $this->actingAs($admin)
            ->post('/admin/social-links', [
                'platform' => 'LinkedIn',
                'url' => 'https://www.linkedin.com/company/shaqoyar',
                'sort_order' => 6,
                'is_active' => '1',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('social_links', [
            'platform' => 'LinkedIn',
            'url' => 'https://www.linkedin.com/company/shaqoyar',
            'sort_order' => 6,
            'is_active' => true,
        ]);

        $this->actingAs($admin)
            ->get('/admin/social-links')
            ->assertOk()
            ->assertSee('LinkedIn')
            ->assertSee('https://www.linkedin.com/company/shaqoyar');
    }

    public function test_admin_dashboard_does_not_display_public_social_links(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $instagram = SocialLink::where('platform', 'Instagram')->firstOrFail();

        $this->actingAs($admin)
            ->get('/admin')
            ->assertOk()
            ->assertDontSee('Official social media links')
            ->assertDontSee($instagram->url);
    }

    public function test_admin_can_update_a_social_media_link(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $socialLink = SocialLink::where('platform', 'Instagram')->firstOrFail();

        $this->actingAs($admin)
            ->put('/admin/social-links/'.$socialLink->id, [
                'platform' => 'Instagram Official',
                'url' => 'https://www.instagram.com/shaqoyar_official',
                'sort_order' => 10,
                'is_active' => '1',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('social_links', [
            'id' => $socialLink->id,
            'platform' => 'Instagram Official',
            'url' => 'https://www.instagram.com/shaqoyar_official',
            'sort_order' => 10,
            'is_active' => true,
        ]);
    }

    public function test_admin_can_remove_a_social_media_link(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $socialLink = SocialLink::where('platform', 'Telegram')->firstOrFail();

        $this->actingAs($admin)
            ->delete('/admin/social-links/'.$socialLink->id)
            ->assertRedirect();

        $this->assertDatabaseMissing('social_links', ['id' => $socialLink->id]);
    }

    public function test_non_admin_users_cannot_manage_social_links(): void
    {
        $this->actingAs(User::factory()->create())
            ->get('/admin/social-links')
            ->assertForbidden();
    }
}
