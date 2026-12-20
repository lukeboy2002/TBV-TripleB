<?php

use App\Livewire\Agenda\AgendaCreate;
use App\Livewire\Agenda\AgendaIndex;
use App\Livewire\Agenda\AgendaShow;
use App\Models\Event;
use App\Models\EventAttendance;
use App\Models\User;
use App\Notifications\EventInvitation;
use Illuminate\Support\Facades\Notification;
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

test('a player can create an invitation from the agenda', function () {
    Notification::fake();
    $this->withoutDefer();
    $other = User::factory()->create();
    $other->assignRole('member');

    $this->actingAs($this->member)->get('/agenda')->assertOk()->assertSee(route('agenda.create'), false);
    $this->actingAs($this->member)->get('/agenda/create')->assertOk()->assertSeeText('Nieuwe uitnodiging');

    Livewire::actingAs($this->member)->test(AgendaCreate::class)
        ->set('title', 'Biljartavond')
        ->set('date', now()->addDays(2)->format('Y-m-d\TH:i'))
        ->set('body', "Eerste regel\n\nTweede alinea")
        ->call('save')
        ->assertHasNoErrors()
        ->assertRedirect(route('agenda.show', 'biljartavond'));

    $event = Event::query()->where('slug', 'biljartavond')->firstOrFail();
    expect($event->user_id)->toBe($this->member->id)
        ->and($event->body)->toBe('<p>Eerste regel</p><p>Tweede alinea</p>')
        ->and(EventAttendance::query()->where('event_id', $event->id)->where('user_id', $this->member->id)->value('status'))->toBe('attending');

    Notification::assertSentTo($other, EventInvitation::class);
    Notification::assertNotSentTo($this->member, EventInvitation::class);
});

test('an invitation needs a title and a date in the future', function () {
    Livewire::actingAs($this->member)->test(AgendaCreate::class)
        ->set('title', '')
        ->set('date', now()->subDay()->format('Y-m-d\TH:i'))
        ->call('save')
        ->assertHasErrors(['title', 'date']);

    expect(Event::query()->count())->toBe(0);
});

test('someone without the member role cannot create an invitation', function () {
    $this->actingAs(User::factory()->create())->get('/agenda/create')->assertForbidden();
});
