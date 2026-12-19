<?php

use App\Models\User;

test('admins can visit the dashboard', function () {
    $this->actingAs(User::factory()->admin()->create());

    $this->get(route('dashboard'))->assertOk();
});

test('editors can visit the dashboard', function () {
    $this->actingAs(User::factory()->create());

    $this->get(route('dashboard'))->assertOk();
});

test('users without an allowed role are forbidden from the dashboard', function () {
    $this->actingAs(User::factory()->create(['role' => 'viewer']));

    $this->get(route('dashboard'))->assertForbidden();
});
