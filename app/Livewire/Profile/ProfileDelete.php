<?php

namespace App\Livewire\Profile;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Livewire\Component;

/**
 * Profiel, onderdeel Account verwijderen. Je wedstrijden en antwoorden in de agenda gaan mee.
 * Zelfde onderdeel en teksten als in de app (TBV-TripleB_App).
 */
class ProfileDelete extends Component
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

    public function deleteAccount(): void
    {
        $this->resetErrorBag();

        /** @var User $user */
        $user = Auth::user();

        if (! Hash::check($this->password, $user->password)) {
            throw ValidationException::withMessages(['password' => 'Dit wachtwoord klopt niet.']);
        }

        // Alleen een eigen foto weggooien, nooit de standaardfoto in members/.
        if ($user->profile_photo_path && str_starts_with($user->profile_photo_path, ProfilePhoto::DIRECTORY.'/')) {
            Storage::disk('public')->delete($user->profile_photo_path);
        }

        // Eerst uitloggen: uitloggen slaat de gebruiker op en zou hem anders opnieuw aanmaken.
        Auth::guard('web')->logout();
        session()->invalidate();
        session()->regenerateToken();

        $user->tokens()->delete();
        $user->delete();

        $this->redirect('/');
    }

    public function render()
    {
        return view('livewire.profile.profile-delete');
    }
}
