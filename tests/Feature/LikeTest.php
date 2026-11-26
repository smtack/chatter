<?php

use App\Models\User;
use App\Models\Post;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('an authenticated user can like a post', function () {
    $user = User::factory()->create();

    $post = Post::factory()->create([
        'user_id' => $user->id,
        'profile_id' => $user->id,
    ]);

    $response = $this->actingAs($user)
        ->postJson(route('post.like', $post));

    $response->assertOk()
        ->assertJson([
            'liked' => true,
            'likesCount' => 1,
        ]);
    
    $this->assertDatabaseHas('post_like', [
        'user_id' => $user->id,
        'post_id' => $post->id,
    ]);
});

test('an authenticated user can unlike a post', function () {
    $user = User::factory()->create();

    $post = Post::factory()->create([
        'user_id' => $user->id,
        'profile_id' => $user->id,
    ]);

    $post->likes()->attach($user->id);

    $response = $this->actingAs($user)
        ->postJson(route('post.like', $post));

    $response->assertOk()
        ->assertJson([
            'liked' => false,
            'likesCount' => 0,
        ]);
    
    $this->assertDatabaseMissing('post_like', [
        'user_id' => $user->id,
        'post_id' => $post->id,
    ]);
});

test('a guest cannot like a post', function() {
    $post = Post::factory()->create();

    $response = $this->postJson(route('post.like', $post));

    $response->assertUnauthorized();

    $this->assertDatabaseMissing('post_like', [
        'post_id' => $post->id,
    ]);
});
