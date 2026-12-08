<?php

namespace App\Livewire\Team;

use App\Actions\Players\PlayerStatistics;
use App\Models\User;
use Illuminate\Support\Collection;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Attributes\Url;
use Livewire\Component;

class TeamIndex extends Component
{
    /** Gebruikersnaam van de gekozen speler; leeg = de eerste speler. */
    #[Url(as: 'speler')]
    public string $player = '';

    /** Leeg = alle jaren. */
    #[Url(as: 'jaar')]
    public ?int $year = null;

    /**
     * @return Collection<int, User>
     */
    #[Computed]
    public function players(): Collection
    {
        return User::role('member')
            ->notBanned()
            ->with('profile')
            ->orderBy('username')
            ->get();
    }

    #[Computed]
    public function currentPlayer(): ?User
    {
        return $this->players->firstWhere('username', $this->player) ?? $this->players->first();
    }

    /**
     * @return array<string, mixed>|null
     */
    #[Computed]
    public function statistics(): ?array
    {
        return $this->currentPlayer ? app(PlayerStatistics::class)($this->currentPlayer, $this->year) : null;
    }

    /**
     * @return Collection<int, int>
     */
    #[Computed]
    public function years(): Collection
    {
        return $this->currentPlayer ? app(PlayerStatistics::class)->yearsPlayed($this->currentPlayer) : collect();
    }

    public function selectPlayer(string $username): void
    {
        $this->player = $username;
        $this->year = null;
        unset($this->currentPlayer, $this->statistics, $this->years);
    }

    /**
     * Naar de vorige (-1) of volgende (1) speler, rondgaand.
     */
    public function step(int $direction): void
    {
        $players = $this->players->values();

        if ($players->isEmpty()) {
            return;
        }

        $index = (int) $players->search(fn (User $user) => $user->is($this->currentPlayer));
        $next = $players[($index + $direction + $players->count()) % $players->count()];

        $this->selectPlayer($next->username);
    }

    public function selectYear(?int $year): void
    {
        $this->year = $year;
        unset($this->statistics);
    }

    #[On('game-completed')]
    public function refreshStatistics(): void
    {
        unset($this->statistics, $this->years);
    }

    /**
     * Eigen profielfoto als die er is, anders de standaardfoto uit members/.
     */
    public function photoUrl(User $user): string
    {
        if ($user->profile_photo_path) {
            return $user->profile_photo_url;
        }

        return $user->profile?->image_path
            ? asset('storage/'.$user->profile->image_path)
            : $user->profile_photo_url;
    }

    public function render()
    {
        return view('livewire.team.team-index');
    }
}
