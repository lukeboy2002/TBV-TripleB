<?php

namespace App\Livewire\Profile;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Livewire\Component;

/**
 * Profiel, onderdeel Wachtwoord wijzigen. Zelfde onderdeel en teksten als in de app (TBV-TripleB_App).
 */
class ProfilePassword extends Component
{
    public string $current_password = '';

    public string $password = '';

    public string $password_confirmation = '';

    public function save(): void
    {
        $this->validate([
            'current_password' => ['required', 'string', 'current_password:web'],
            'password' => ['required', 'string', Password::default(), 'confirmed'],
        ], [
            'current_password.current_password' => 'Je huidige wachtwoord klopt niet.',
            'password.confirmed' => 'De twee nieuwe wachtwoorden zijn niet gelijk.',
        ], [
            'current_password' => 'huidig wachtwoord',
            'password' => 'nieuw wachtwoord',
        ]);

        /** @var User $user */
        $user = auth()->user();
        $user->forceFill(['password' => Hash::make($this->password)])->save();

        $this->reset('current_password', 'password', 'password_confirmation');
        $this->dispatch('password-saved');
    }

    public function render()
    {
        return view('livewire.profile.profile-password');
    }
}
