<?php

namespace App\Livewire\Profile;

use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Spatie\LaravelPasskeys\Actions\GeneratePasskeyRegisterOptionsAction;
use Spatie\LaravelPasskeys\Actions\StorePasskeyAction;
use Spatie\LaravelPasskeys\Models\Passkey;
use Spatie\LaravelPasskeys\Support\Config;
use Throwable;

/**
 * Profiel, onderdeel Passkeys: toevoegen en verwijderen. Ze gelden ook voor de app.
 * Zelfde onderdeel en teksten als in de app (TBV-TripleB_App).
 */
class ProfilePasskeys extends Component
{
    #[Validate('required|string|max:255', as: 'naam')]
    public string $name = '';

    /**
     * @return Collection<int, Passkey>
     */
    #[Computed]
    public function passkeys(): Collection
    {
        return $this->user()->passkeys()->latest()->get();
    }

    /**
     * Stap 1: controleer de naam en geef de browser de opties om een passkey te maken.
     *
     * @return array<string, mixed>
     */
    public function registerOptions(): array
    {
        $this->validate();

        $options = Config::getAction('generate_passkey_register_options', GeneratePasskeyRegisterOptionsAction::class)
            ->execute($this->user());

        session()->put('passkey-registration-options', $options);

        return json_decode($options, true);
    }

    /**
     * Stap 2: sla de passkey op die de browser gemaakt heeft.
     */
    public function store(string $passkeyJson): void
    {
        $options = session()->pull('passkey-registration-options');

        try {
            Config::getAction('store_passkey', StorePasskeyAction::class)->execute(
                $this->user(),
                $passkeyJson,
                (string) $options,
                request()->getHost(),
                ['name' => $this->name],
            );
        } catch (Throwable) {
            throw ValidationException::withMessages(['name' => 'De passkey kon niet worden opgeslagen. Probeer het opnieuw.']);
        }

        $this->reset('name');
        unset($this->passkeys);
    }

    public function delete(int $passkeyId): void
    {
        $this->user()->passkeys()->whereKey($passkeyId)->delete();
        unset($this->passkeys);
    }

    private function user(): User
    {
        /** @var User */
        return auth()->user();
    }

    public function render()
    {
        return view('livewire.profile.profile-passkeys');
    }
}
