<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserSocialLinksTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_save_and_update_their_own_social_links(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->put('/social-links', [
                'social_tiktok' => 'https://www.tiktok.com/@member',
                'social_youtube' => 'https://www.youtube.com/@member',
                'social_instagram' => 'https://www.instagram.com/member',
                'social_facebook' => 'https://www.facebook.com/member',
            ])
            ->assertRedirect(route('social-links.edit'));

        $user->refresh();

        $this->assertSame('https://www.tiktok.com/@member', $user->social_tiktok);
        $this->assertSame('https://www.youtube.com/@member', $user->social_youtube);
        $this->assertSame('https://www.instagram.com/member', $user->social_instagram);
        $this->assertSame('https://www.facebook.com/member', $user->social_facebook);

        $this->actingAs($user)
            ->get('/social-links')
            ->assertOk()
            ->assertSee('https://www.tiktok.com/@member')
            ->assertSee('https://www.youtube.com/@member')
            ->assertSee('https://www.instagram.com/member')
            ->assertSee('https://www.facebook.com/member');
    }

    public function test_user_social_links_are_optional(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->put('/social-links', [
                'social_tiktok' => 'https://www.tiktok.com/@only',
                'social_youtube' => '',
                'social_instagram' => null,
                'social_facebook' => '',
            ])
            ->assertSessionHasNoErrors();

        $user->refresh();

        $this->assertSame('https://www.tiktok.com/@only', $user->social_tiktok);
        $this->assertNull($user->social_youtube);
        $this->assertNull($user->social_instagram);
        $this->assertNull($user->social_facebook);
    }

    public function test_user_social_links_must_be_valid_urls(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->put('/social-links', [
                'social_instagram' => 'not-a-valid-url',
            ])
            ->assertSessionHasErrors('social_instagram');
    }

    public function test_saved_links_are_displayed_on_the_dashboard(): void
    {
        $user = User::factory()->create([
            'social_facebook' => 'https://www.facebook.com/member',
        ]);

        $this->actingAs($user)
            ->get('/dashboard')
            ->assertOk()
            ->assertSee('My social media links')
            ->assertSee('https://www.facebook.com/member');
    }

    public function test_guests_cannot_manage_social_links(): void
    {
        $this->get('/social-links')->assertRedirect('/login');
        $this->put('/social-links', ['social_tiktok' => 'https://www.tiktok.com/@guest'])->assertRedirect('/login');
    }
}
