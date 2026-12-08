<?php

use App\Models\User;
use Spatie\Permission\Models\Role;

beforeEach(function () {
    Role::firstOrCreate(['name' => 'member']);
    Role::firstOrCreate(['name' => 'admin']);
});

test('the blog is not in the menus, but its pages still work', function () {
    $this->get('/')->assertOk()->assertDontSee(route('posts.index').'"', false);
    $this->get('/posts')->assertOk();

    $member = User::factory()->create();
    $member->assignRole('member');

    $this->actingAs($member)->get('/')->assertOk()
        ->assertDontSee(route('posts.index').'"', false)
        ->assertDontSee(route('post.create').'"', false)
        ->assertSee(route('events.index'), false);
});
