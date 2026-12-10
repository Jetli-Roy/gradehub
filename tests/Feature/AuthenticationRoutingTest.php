<?php

namespace Tests\Feature;

use Tests\TestCase;

class AuthenticationRoutingTest extends TestCase
{
    public function test_guest_is_redirected_to_login_when_opening_dashboard(): void
    {
        $this->get(route('dashboard'))->assertRedirect(route('login'));
    }

    public function test_login_and_register_pages_are_available_to_guests(): void
    {
        $this->get(route('login'))->assertOk();
        $this->get(route('register'))->assertOk();
    }

    public function test_logout_route_only_accepts_post_requests(): void
    {
        $this->get(route('logout'))->assertStatus(405);
    }
}
