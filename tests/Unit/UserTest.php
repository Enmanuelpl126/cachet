<?php

use App\Models\User;
use Filament\Panel;
use PHPUnit\Framework\TestCase;

final class UserTest extends TestCase
{
    public function test_it_identifies_an_admin_user(): void
    {
        $user = new User;
        $user->is_admin = true;

        self::assertTrue($user->isAdmin());
    }

    public function test_it_identifies_a_non_admin_user(): void
    {
        $user = new User;
        $user->is_admin = false;

        self::assertFalse($user->isAdmin());
    }

    public function test_it_allows_an_admin_to_access_the_panel(): void
    {
        $user = new User;
        $user->is_admin = true;

        self::assertTrue($user->canAccessPanel(Mockery::mock(Panel::class)));
    }

    public function test_it_denies_a_non_admin_access_to_the_panel(): void
    {
        $user = new User;
        $user->is_admin = false;

        self::assertFalse($user->canAccessPanel(Mockery::mock(Panel::class)));
    }
}
