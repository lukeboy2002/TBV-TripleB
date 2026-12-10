<?php

use App\Models\User;
use Spatie\Permission\Models\Role;

beforeEach(function () {
    Role::firstOrCreate(['name' => 'member']);
    Role::firstOrCreate(['name' => 'admin']);
});

test('the blog and images are not in the menus, but their pages still work', function () {
    $this->get('/')->assertOk()
        ->assertDontSee(route('posts.index').'"', false)
        ->assertDontSee(route('albums.index').'"', false);
    $this->get('/posts')->assertOk();
    $this->get('/albums')->assertOk();

    $member = User::factory()->create();
    $member->assignRole('member');

    $this->actingAs($member)->get('/')->assertOk()
        ->assertDontSee(route('posts.index').'"', false)
        ->assertDontSee(route('post.create').'"', false)
        ->assertDontSee(route('albums.index').'"', false)
        ->assertDontSee(route('album.create').'"', false)
        ->assertSee(route('events.index'), false);
});
