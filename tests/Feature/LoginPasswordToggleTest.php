<?php

namespace Tests\Feature;

use Tests\TestCase;

class LoginPasswordToggleTest extends TestCase
{
    public function test_login_page_has_an_accessible_show_password_toggle(): void
    {
        $this->get('/login')
            ->assertOk()
            ->assertSee('id="password"', false)
            ->assertSee('type="password"', false)
            ->assertSee('data-password-toggle="password"', false)
            ->assertSee('aria-pressed="false"', false)
            ->assertSee('aria-label="Show password"', false)
            ->assertSee('>Show</span>', false);
    }
}
