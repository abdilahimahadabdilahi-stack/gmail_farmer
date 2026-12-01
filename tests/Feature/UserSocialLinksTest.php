<?php

namespace Tests\Feature;

use App\Models\SocialLink;
use App\Models\SocialTask;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserSocialLinksTest extends TestCase
{
    use RefreshDatabase;

    public function test_users_cannot_access_social_link_management_routes(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/social-links')->assertNotFound();
        $this->actingAs($user)
            ->put('/social-links', ['social_tiktok' => 'https://www.tiktok.com/@member'])
            ->assertNotFound();
    }

    public function test_user_dashboard_and_tasks_have_no_social_media_links_outside_about(): void
    {
        $user = User::factory()->create();
        $instagram = SocialLink::where('platform', 'Instagram')->firstOrFail();

        $this->actingAs($user)
            ->get('/dashboard')
            ->assertOk()
            ->assertDontSee('My social media links')
            ->assertDontSee('Manage my links')
            ->assertDontSee('name="social_tiktok"', false)
            ->assertDontSee($instagram->url);

        $this->actingAs($user)
            ->get('/tasks')
            ->assertOk()
            ->assertDontSee('Official social media links')
            ->assertDontSee($instagram->url);
    }

    public function test_tasks_page_does_not_render_social_task_cards_or_links(): void
    {
        $user = User::factory()->create();
        SocialTask::create([
            'platform' => 'Instagram',
            'title' => 'Follow the shaqo-yar Instagram page',
            'description' => 'Follow the page and submit proof.',
            'action_url' => 'https://www.instagram.com/shaqoyar-test',
            'reward_amount' => 0.50,
            'is_active' => true,
        ]);

        $this->actingAs($user)
            ->get('/tasks')
            ->assertOk()
            ->assertDontSee('Instagram, Facebook &amp; Telegram actions', false)
            ->assertDontSee('Follow the shaqo-yar Instagram page')
            ->assertDontSee('https://www.instagram.com/shaqoyar-test')
            ->assertDontSee('Open Instagram task')
            ->assertDontSee('name="social_task_id"', false);
    }

    public function test_landing_page_displays_admin_managed_social_links_only_in_about(): void
    {
        $instagram = SocialLink::where('platform', 'Instagram')->firstOrFail();
        $tiktok = SocialLink::where('platform', 'TikTok')->firstOrFail();
        $facebook = SocialLink::where('platform', 'Facebook')->firstOrFail();
        $youtube = SocialLink::where('platform', 'YouTube')->firstOrFail();

        $this->get('/')
            ->assertOk()
            ->assertSee('Official social media links')
            ->assertSee($instagram->url)
            ->assertSee($tiktok->url)
            ->assertSee($facebook->url)
            ->assertSee($youtube->url);
    }
}
