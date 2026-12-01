<?php

use App\Models\User;

it('identifies an admin user', function () {
    $user = new User();
    $user->is_admin = true;

    expect($user->isAdmin())->toBeTrue();
});

it('identifies a non-admin user', function () {
    $user = new User();
    $user->is_admin = false;

    expect($user->isAdmin())->toBeFalse();
});
