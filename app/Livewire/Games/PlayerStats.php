<?php

namespace App\Livewire\Games;

use App\Actions\Players\PlayerStatistics;
use App\Models\User;
use Illuminate\Support\Collection;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Attributes\Url;
use Livewire\Component;

/**
 * De stand, zoals in de app: sorteren op punten, gemiddelde, gewonnen, bekers of gespeeld.
 * Telt alleen afgeronde wedstrijden mee.
 */
class PlayerStats extends Component
{
    /**
     * Kolommen waarop gesorteerd kan worden, met hun label.
     *
     * @var array<string, string>
     */
    public const SORTABLE_COLUMNS = [
        'completed_points' => 'Punten',
        'completed_average' => 'Gem.',
        'completed_won' => 'Gewonnen',
        'completed_cups' => 'Bekers',
        'completed_played' => 'Gespeeld',
    ];

    #[Url(as: 'sort')]
    public string $sortBy = 'completed_points';

    public function sort(string $column): void
    {
        if (array_key_exists($column, self::SORTABLE_COLUMNS)) {
            $this->sortBy = $column;
            unset($this->players);
        }
    }

    #[On('game-completed')]
    public function refreshStandings(): void
    {
        unset($this->players);
    }

    /**
     * @return Collection<int, User>
     */
    #[Computed]
    public function players(): Collection
    {
        $sortBy = array_key_exists($this->sortBy, self::SORTABLE_COLUMNS) ? $this->sortBy : 'completed_points';

        return app(PlayerStatistics::class)->standings(sortBy: $sortBy);
    }

    public function render()
    {
        return view('livewire.games.player-stats', [
            'columns' => self::SORTABLE_COLUMNS,
        ]);
    }
}
