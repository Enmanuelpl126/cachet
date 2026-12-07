<?php

use App\Models\User;
use Eris\Generators;
use Eris\TestTrait;
use Filament\Panel;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

final class UserPropertyTest extends TestCase
{
    use TestTrait;

    public function test_panel_access_is_granted_if_and_only_if_the_generated_role_is_admin(): void
    {
        $this->forAll(Generators::bool())
            ->then(function (bool $isAdmin): void {
                $user = new User;
                $user->is_admin = $isAdmin;

                self::assertSame($isAdmin, $user->isAdmin());
                self::assertSame($isAdmin, $user->canAccessPanel(Mockery::mock(Panel::class)));
            });
    }

    public function test_generated_passwords_are_stored_as_verifiable_hashes(): void
    {
        $this->forAll(Generators::string())
            ->then(function (string $password): void {
                $user = new User;
                $user->password = $password;

                self::assertNotSame($password, $user->password);
                self::assertTrue(Hash::check($password, $user->password));
            });
    }

    public function test_generated_email_verification_dates_are_cast_to_date_objects(): void
    {
        $this->forAll(Generators::choose(0, 2_000_000_000))
            ->then(function (int $timestamp): void {
                $user = new User;
                $user->email_verified_at = gmdate('Y-m-d H:i:s', $timestamp);

                self::assertInstanceOf(DateTimeInterface::class, $user->email_verified_at);
            });
    }
}
