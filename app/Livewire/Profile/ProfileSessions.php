<?php

namespace App\Livewire\Profile;

use App\Models\User;
use App\Support\SessionDevice;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Livewire\Component;

/**
 * Profiel, onderdeel Browsersessies: waar je bent ingelogd en overal anders uitloggen.
 * Site en app delen de tabel sessions, dus je ziet (en sluit) ze allebei.
 * Zelfde onderdeel en teksten als in de app (TBV-TripleB_App).
 */
class ProfileSessions extends Component
{
    public bool $confirming = false;

    public string $password = '';

    public function ask(): void
    {
        $this->confirming = true;
        $this->reset('password');
        $this->resetErrorBag();
    }

    public function cancel(): void
    {
        $this->reset('confirming', 'password');
        $this->resetErrorBag();
    }

    public function logoutOtherSessions(): void
    {
        $this->resetErrorBag();

        /** @var User $user */
        $user = Auth::user();

        if (! Hash::check($this->password, $user->password)) {
            throw ValidationException::withMessages(['password' => 'Dit wachtwoord klopt niet.']);
        }

        // Nieuwe "ingelogd blijven"-sleutel, zodat andere apparaten niet via hun cookie terugkomen.
        $user->setRememberToken(Str::random(60));
        $user->save();
        Auth::guard('web')->logoutOtherDevices($this->password);

        DB::table(config('session.table', 'sessions'))
            ->where('user_id', $user->getAuthIdentifier())
            ->where('id', '!=', session()->getId())
            ->delete();

        $this->reset('confirming', 'password');
        $this->dispatch('sessions-closed');
    }

    /**
     * @return Collection<int, object{device: string, mobile: bool, ip: ?string, current: bool, last_active: string}>
     */
    public function sessions(): Collection
    {
        if (config('session.driver') !== 'database') {
            return collect();
        }

        return DB::table(config('session.table', 'sessions'))
            ->where('user_id', Auth::id())
            ->orderByDesc('last_activity')
            ->get()
            ->map(fn (object $session): object => (object) [
                'device' => SessionDevice::describe($session->user_agent),
                'mobile' => SessionDevice::isMobile($session->user_agent),
                'ip' => $session->ip_address,
                'current' => $session->id === session()->getId(),
                'last_active' => Carbon::createFromTimestamp($session->last_activity)->diffForHumans(),
            ]);
    }

    public function render()
    {
        return view('livewire.profile.profile-sessions', ['sessions' => $this->sessions()]);
    }
}
