<?php

use App\Actions\Players\PlayerStatistics;
use App\Livewire\Games\PlayerStats;
use App\Livewire\Team\TeamIndex;
use App\Models\Game;
use App\Models\GamePlayer;
use App\Models\User;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;

beforeEach(function () {
    Role::firstOrCreate(['name' => 'member']);
    Role::firstOrCreate(['name' => 'admin']);
});

function teamPlayer(string $username): User
{
    $user = User::factory()->create(['username' => $username]);
    $user->assignRole('member');

    return $user;
}

/**
 * Afgeronde wedstrijd; $positions: username => position (1 = beker, hoogste = winnaar).
 */
function completedGame(string $date, array $positions, array $users, string $status = 'completed'): Game
{
    $game = Game::create(['date' => $date, 'status' => $status]);
    $count = count($positions);

    foreach ($positions as $username => $position) {
        GamePlayer::create([
            'game_id' => $game->id,
            'user_id' => $users[$username]->id,
            'position' => $position,
            'points' => 6 + $position,
            'is_winner' => $position === $count,
        ]);
    }

    return $game;
}

test('player statistics count only completed games', function () {
    $users = ['anna' => teamPlayer('anna'), 'bert' => teamPlayer('bert'), 'cor' => teamPlayer('cor')];

    completedGame('2026-11-01', ['anna' => 3, 'bert' => 2, 'cor' => 1], $users);
    completedGame('2026-12-01', ['anna' => 1, 'bert' => 3, 'cor' => 2], $users);
    completedGame('2026-12-08', ['anna' => 2, 'bert' => 1, 'cor' => 3], $users, 'in_progress');

    $stats = app(PlayerStatistics::class)($users['anna']);

    expect($stats['played'])->toBe(2)
        ->and($stats['won'])->toBe(1)
        ->and($stats['cups'])->toBe(1)
        ->and($stats['points'])->toBe(9 + 7)
        ->and($stats['win_percentage'])->toBe(50)
        ->and($stats['best_place'])->toBe(1)
        ->and($stats['rank'])->toBe(2) // bert heeft 17 punten, anna 16
        ->and($stats['form']->pluck('place')->all())->toBe([3, 1])
        ->and($stats['form']->first()['is_cup'])->toBeTrue()
        ->and($stats['recent'])->toHaveCount(2);
});

test('team page shows the chosen player with form and recent games', function () {
    $users = ['anna' => teamPlayer('anna'), 'bert' => teamPlayer('bert')];
    completedGame('2026-12-01', ['anna' => 2, 'bert' => 1], $users);

    $this->get('/team')->assertOk()->assertSee('anna')->assertSee('bert');

    Livewire::test(TeamIndex::class)
        ->assertSet('player', '')
        ->call('selectPlayer', 'bert')
        ->assertSet('player', 'bert')
        ->assertSee('Vorm')
        ->assertSee('Laatste wedstrijden')
        ->assertSee('2e van 2')
        ->assertSee('Gespeeld');
});

test('team page works without any games', function () {
    teamPlayer('anna');

    $this->get('/team')->assertOk()->assertSee('Nog geen wedstrijden gespeeld');
});

test('team players are listed in standings order', function () {
    $users = ['anna' => teamPlayer('anna'), 'bert' => teamPlayer('bert'), 'cor' => teamPlayer('cor')];
    completedGame('2026-12-01', ['anna' => 1, 'bert' => 3], $users);

    $component = Livewire::test(TeamIndex::class);

    expect($component->instance()->players->pluck('username')->all())->toBe(['bert', 'anna', 'cor'])
        ->and($component->instance()->currentPlayer->username)->toBe('bert');
});

test('standings page sorts by the chosen column and counts only completed games', function () {
    $users = ['anna' => teamPlayer('anna'), 'bert' => teamPlayer('bert')];
    completedGame('2026-11-01', ['anna' => 1, 'bert' => 2], $users);
    completedGame('2026-12-01', ['anna' => 1, 'bert' => 2], $users);
    completedGame('2026-12-08', ['anna' => 2, 'bert' => 1], $users, 'in_progress');

    $this->get('/games')->assertOk()->assertSee('Stand')->assertSee('Gewonnen');

    $component = Livewire::test(PlayerStats::class);
    expect($component->instance()->players->pluck('username')->all())->toBe(['bert', 'anna']);

    $component->call('sort', 'completed_cups')->assertSet('sortBy', 'completed_cups');
    expect($component->instance()->players->pluck('username')->all())->toBe(['anna', 'bert'])
        ->and((int) $component->instance()->players->first()->completed_cups)->toBe(2);

    $component->call('sort', 'not_a_column')->assertSet('sortBy', 'completed_cups');
});
