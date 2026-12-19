<?php

use App\Models\Post;
use App\Models\User;

test('editors can change their own posts', function (string $ability) {
    $editor = User::factory()->create();
    $post = Post::factory()->for($editor)->create();

    expect($editor->can($ability, $post))->toBeTrue();
})->with(['update', 'delete']);

test('editors cannot change posts written by someone else', function (string $ability) {
    $editor = User::factory()->create();
    $post = Post::factory()->for(User::factory())->create();

    expect($editor->can($ability, $post))->toBeFalse();
})->with(['update', 'delete', 'restore', 'forceDelete']);

test('admins can do everything to any post', function (string $ability) {
    $admin = User::factory()->admin()->create();
    $post = Post::factory()->for(User::factory())->create();

    expect($admin->can($ability, $post))->toBeTrue();
})->with(['view', 'update', 'delete', 'restore', 'forceDelete']);

test('editors can view and create posts', function () {
    $editor = User::factory()->create();

    expect($editor->can('viewAny', Post::class))->toBeTrue()
        ->and($editor->can('create', Post::class))->toBeTrue();
});
