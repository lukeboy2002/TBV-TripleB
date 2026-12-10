<?php

namespace App\Livewire\Profile;

use App\Models\Profile;
use App\Models\User;
use Illuminate\Validation\Rule;
use Livewire\Component;

/**
 * Profiel, onderdeel Gegevens: gebruikersnaam, naam, e-mail, woonplaats en "Over mij".
 * Zelfde onderdeel en teksten als in de app (TBV-TripleB_App).
 */
class ProfileDetails extends Component
{
    public string $username = '';

    public string $name = '';

    public string $email = '';

    public string $city = '';

    public string $body = '';

    public function mount(): void
    {
        $user = $this->user();

        $this->username = (string) $user->username;
        $this->name = (string) $user->name;
        $this->email = (string) $user->email;
        $this->city = (string) $user->profile?->city;
        $this->body = (string) $user->profile?->body;
    }

    public function save(): void
    {
        $user = $this->user();

        $this->username = trim($this->username);
        $this->email = trim($this->email);

        $validated = $this->validate([
            'username' => ['required', 'string', 'alpha_dash', 'max:255', Rule::unique('users')->ignore($user->id)],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'city' => ['nullable', 'string', 'max:255'],
            'body' => ['nullable', 'string', 'max:20000'],
        ], [], [
            'username' => 'gebruikersnaam',
            'name' => 'naam',
            'email' => 'e-mailadres',
            'city' => 'woonplaats',
            'body' => 'over mij',
        ]);

        $user->forceFill([
            'username' => $validated['username'],
            'name' => $validated['name'],
            'email' => $validated['email'],
        ])->save();

        Profile::updateOrCreate(['user_id' => $user->id], [
            'city' => $validated['city'] ?: null,
            'body' => $validated['body'] ?: null,
        ]);

        $this->dispatch('profile-updated');
        $this->dispatch('saved');
    }

    private function user(): User
    {
        /** @var User */
        return auth()->user()->fresh('profile');
    }

    public function render()
    {
        return view('livewire.profile.profile-details');
    }
}
