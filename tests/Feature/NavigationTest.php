<?php

use App\Models\User;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

beforeEach(function () {
    Role::firstOrCreate(['name' => 'member']);
    Role::firstOrCreate(['name' => 'admin']);
});

test('images are not in the menus, but their pages still work; the blog is gone', function () {
    $this->get('/')->assertOk()
        ->assertDontSee('/posts', false)
        ->assertDontSee(route('albums.index').'"', false);
    $this->get('/posts')->assertNotFound();
    $this->get('/albums')->assertOk();

    $member = User::factory()->create();
    $member->assignRole('member');

    $this->actingAs($member)->get('/')->assertOk()
        ->assertDontSee('/posts', false)
        ->assertDontSee('/post/create', false)
        ->assertDontSee(route('albums.index').'"', false)
        ->assertDontSee(route('album.create').'"', false)
        ->assertSee(route('agenda.index'), false)
        ->assertSeeText('Agenda');
});

test('invite, new game and new event are no longer offered', function () {
    $permissions = collect(['create:user', 'create:game', 'create:event'])
        ->map(fn (string $name) => Permission::firstOrCreate(['name' => $name]));

    $member = User::factory()->create();
    $member->assignRole('member');
    $member->givePermissionTo($permissions);

    foreach (['/', '/games', '/agenda'] as $url) {
        $this->actingAs($member)->get($url)->assertOk()
            ->assertDontSee('/categories', false)
            ->assertDontSee(route('invitations.index').'"', false)
            ->assertDontSee(route('game.create').'"', false)
            ->assertDontSee('/events/create', false);
    }
});
