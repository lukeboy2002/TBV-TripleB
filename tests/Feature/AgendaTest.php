<?php

use App\Livewire\Agenda\AgendaIndex;
use App\Livewire\Agenda\AgendaShow;
use App\Models\Event;
use App\Models\EventAttendance;
use App\Models\User;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;

beforeEach(function () {
    Role::firstOrCreate(['name' => 'member', 'guard_name' => 'web']);

    $this->member = User::factory()->create(['username' => 'antoine']);
    $this->member->assignRole('member');
});

test('the agenda shows upcoming invitations with how many come', function () {
    $other = User::factory()->create();
    $other->assignRole('member');
    $event = Event::factory()->create(['title' => 'Biljartavond', 'date' => now()->addDays(3), 'end_date' => null]);
    Event::factory()->create(['title' => 'Vorig jaar', 'date' => now()->subYear(), 'end_date' => null]);
    EventAttendance::create(['event_id' => $event->id, 'user_id' => $other->id, 'status' => 'attending']);

    $this->actingAs($this->member)->get('/agenda')
        ->assertOk()
        ->assertSeeText('Agenda')
        ->assertSeeText('Biljartavond')
        ->assertDontSeeText('Vorig jaar')
        ->assertSeeText('1 komen')
        ->assertSeeText('1 open')
        ->assertSeeText('Geef aan of je komt');
});

test('a player can say whether they come', function () {
    $event = Event::factory()->create(['date' => now()->addDay(), 'end_date' => null]);

    $this->actingAs($this->member)->get('/agenda/'.$event->slug)->assertOk()->assertSeeText('Nog niet gereageerd');

    Livewire::actingAs($this->member)->test(AgendaShow::class, ['event' => $event])
        ->call('respond', 'maybe')
        ->call('respond', 'attending')
        ->assertSeeText('Komen');

    expect(EventAttendance::where('event_id', $event->id)->where('user_id', $this->member->id)->sole()->status)->toBe('attending');

    Livewire::actingAs($this->member)->test(AgendaIndex::class)->assertSeeText('Ik kom');
});

test('the text of an invitation is shown without scripts', function () {
    $event = Event::factory()->create(['date' => now()->addDay(), 'body' => '<p onclick="x()">Hallo <strong>allemaal</strong></p><script>alert(1)</script>']);

    $this->actingAs($this->member)->get('/agenda/'.$event->slug)
        ->assertSee('<p>Hallo <strong>allemaal</strong></p>', false)
        ->assertDontSee('onclick', false)
        ->assertDontSee('<script>alert', false);
});

test('old event addresses lead to the agenda', function () {
    $this->actingAs($this->member);

    $this->get('/events')->assertRedirect('/agenda');
    $this->get('/events/biljartavond')->assertRedirect('/agenda/biljartavond');
});

test('guests cannot see the agenda', function () {
    $this->get('/agenda')->assertRedirect(route('login'));
});
