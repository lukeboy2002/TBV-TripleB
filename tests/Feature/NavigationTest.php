<?php

use App\Models\User;
use Spatie\Permission\Models\Permission;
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
        ->assertSee(route('agenda.index'), false)
        ->assertSeeText('Agenda');
});

test('category, invite, new game and new event are no longer offered', function () {
    $permissions = collect(['create:category', 'create:user', 'create:game', 'create:event'])
        ->map(fn (string $name) => Permission::firstOrCreate(['name' => $name]));

    $member = User::factory()->create();
    $member->assignRole('member');
    $member->givePermissionTo($permissions);

    foreach (['/', '/games', '/agenda'] as $url) {
        $this->actingAs($member)->get($url)->assertOk()
            ->assertDontSee(route('categories.index').'"', false)
            ->assertDontSee(route('invitations.index').'"', false)
            ->assertDontSee(route('game.create').'"', false)
            ->assertDontSee('/events/create', false);
    }
});
