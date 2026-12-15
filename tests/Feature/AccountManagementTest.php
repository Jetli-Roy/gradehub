<?php

namespace Tests\Feature;

use Tests\TestCase;

class AccountManagementTest extends TestCase
{
    public function test_guest_is_redirected_to_login_from_account_management(): void
    {
        $this->get(route('accounts.index'))->assertRedirect(route('login'));
    }

    public function test_guest_cannot_change_account_status_or_password(): void
    {
        $this->patch(route('accounts.status', 1))->assertRedirect(route('login'));
        $this->patch(route('accounts.password', 1))->assertRedirect(route('login'));
    }
}
