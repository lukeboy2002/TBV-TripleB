<?php

namespace App\Actions\Players;

use App\Models\GamePlayer;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

/**
 * Alle cijfers voor een speler op de teampagina, over afgeronde wedstrijden (alles, of één jaar).
 * Zelfde berekening als de spelerspagina in de app.
 */
class PlayerStatistics
{
    private const FORM_GAMES = 10;

    private const RECENT_GAMES = 5;

    /**
     * @return array{
     *     rank: int|null,
     *     players_ranked: int,
     *     played: int,
     *     won: int,
     *     cups: int,
     *     points: int,
     *     average_points: float,
     *     win_percentage: int,
     *     average_place: float|null,
     *     best_place: int|null,
     *     form: Collection<int, array{place: int, players: int, is_winner: bool, is_cup: bool}>,
     *     recent: Collection<int, GamePlayer>,
     * }
     */
    public function __invoke(User $player, ?int $year = null): array
    {
        $standings = $this->standings($year)
            ->filter(fn (User $user) => $user->completed_played > 0)
            ->values();

        $totals = $this->withGameStats(User::query()->whereKey($player->id), $year)->firstOrFail();
        $rankIndex = $standings->search(fn (User $user) => $user->is($player));

        $participations = $player->gamePlayers()
            ->inCompletedGame($year)
            ->with(['game' => fn ($query) => $query->withCount('gamePlayers')])
            ->get()
            ->sortByDesc(fn (GamePlayer $gamePlayer) => [$gamePlayer->game->date, $gamePlayer->game->id])
            ->values();

        $places = $participations->map(
            fn (GamePlayer $gamePlayer) => $gamePlayer->finishingPlace($gamePlayer->game->game_players_count)
        )->filter();

        $played = (int) $totals->completed_played;

        return [
            'rank' => $rankIndex === false ? null : $rankIndex + 1,
            'players_ranked' => $standings->count(),
            'played' => $played,
            'won' => (int) $totals->completed_won,
            'cups' => (int) $totals->completed_cups,
            'points' => (int) $totals->completed_points,
            'average_points' => round((float) $totals->completed_average, 2),
            'win_percentage' => $played > 0 ? (int) round($totals->completed_won / $played * 100) : 0,
            'average_place' => $places->isEmpty() ? null : round($places->avg(), 1),
            'best_place' => $places->min(),
            'form' => $participations->take(self::FORM_GAMES)->map(fn (GamePlayer $gamePlayer) => [
                'place' => (int) $gamePlayer->finishingPlace($gamePlayer->game->game_players_count),
                'players' => $gamePlayer->game->game_players_count,
                'is_winner' => (bool) $gamePlayer->is_winner,
                'is_cup' => $gamePlayer->hasWonCup(),
            ]),
            'recent' => $participations->take(self::RECENT_GAMES),
        ];
    }

    /**
     * Alle spelers op volgorde van de stand (standaard meeste punten eerst, dan op naam),
     * met de completed_*-totalen. Spelers zonder wedstrijden staan bij punten achteraan.
     * $sortBy is een van de completed_*-kolommen.
     *
     * @return Collection<int, User>
     */
    public function standings(?int $year = null, string $sortBy = 'completed_points'): Collection
    {
        return $this->withGameStats(User::role('member')->notBanned()->with('profile'), $year)
            ->get()
            ->sortBy([
                fn (User $a, User $b) => (float) $b->{$sortBy} <=> (float) $a->{$sortBy},
                fn (User $a, User $b) => strcasecmp($a->username, $b->username),
            ])
            ->values();
    }

    /**
     * Jaren waarin deze speler een afgeronde wedstrijd speelde, nieuwste eerst.
     *
     * @return Collection<int, int>
     */
    public function yearsPlayed(User $player): Collection
    {
        return $player->gamePlayers()
            ->inCompletedGame()
            ->with('game:id,date')
            ->get()
            ->map(fn (GamePlayer $gamePlayer) => (int) $gamePlayer->game->date->format('Y'))
            ->unique()
            ->sortDesc()
            ->values();
    }

    /**
     * Totalen over afgeronde wedstrijden: completed_played, completed_won, completed_cups,
     * completed_points en completed_average. Eigen namen, omdat User al accessors heeft
     * voor total_points e.d. die ook lopende wedstrijden meetellen.
     *
     * @param  Builder<User>  $query
     * @return Builder<User>
     */
    private function withGameStats(Builder $query, ?int $year): Builder
    {
        $completed = fn (Builder $query): Builder => $query->inCompletedGame($year);

        return $query->withCount([
            'gamePlayers as completed_played' => $completed,
            'gamePlayers as completed_won' => fn (Builder $query) => $completed($query)->where('is_winner', true),
            'gamePlayers as completed_cups' => fn (Builder $query) => $completed($query)->where('position', 1),
        ])
            ->withSum(['gamePlayers as completed_points' => $completed], 'points')
            ->withAvg(['gamePlayers as completed_average' => $completed], 'points');
    }
}
