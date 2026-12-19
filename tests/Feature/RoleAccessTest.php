<?php

use App\Models\User;

test('guests are redirected from /admin to the login page', function () {
    $this->get(route('admin.index'))->assertRedirect(route('login'));
});

test('editors get 403 on /admin', function () {
    $editor = User::factory()->create();

    $this->actingAs($editor)->get(route('admin.index'))->assertForbidden();
});

test('admins get 200 on /admin', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)->get(route('admin.index'))->assertOk();
});
