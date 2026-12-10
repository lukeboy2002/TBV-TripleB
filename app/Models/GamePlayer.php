<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GamePlayer extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'game_id',
        'user_id',
        'position',
        'points',
        'is_winner',
        'cup_photo_path',
    ];

    public function game(): BelongsTo
    {
        return $this->belongsTo(Game::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Alleen deelnames aan afgeronde wedstrijden, eventueel van één jaar.
     *
     * @param  Builder<GamePlayer>  $query
     */
    public function scopeInCompletedGame(Builder $query, ?int $year = null): void
    {
        $query->whereHas('game', fn (Builder $query) => $query
            ->where('status', 'completed')
            ->when($year, fn (Builder $query, int $year) => $query->whereYear('date', $year)));
    }

    /**
     * Eindplaats in de wedstrijd: 1 = winnaar, laatste plek = beker.
     */
    public function finishingPlace(int $totalPlayers): ?int
    {
        return $this->position === null ? null : $totalPlayers - $this->position + 1;
    }

    public function hasWonCup(): bool
    {
        return (int) $this->position === 1;
    }
}
