<?php

namespace App\Livewire\Profile;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Laravel\Fortify\Actions\ConfirmTwoFactorAuthentication;
use Laravel\Fortify\Actions\DisableTwoFactorAuthentication;
use Laravel\Fortify\Actions\EnableTwoFactorAuthentication;
use Laravel\Fortify\Actions\GenerateNewRecoveryCodes;
use Laravel\Fortify\Fortify;
use Livewire\Attributes\Locked;
use Livewire\Component;

/**
 * Profiel, onderdeel Tweestapsverificatie (authenticator-app + herstelcodes).
 * Werkt met dezelfde kolommen als Fortify, dus aan op de site = aan in de app en andersom.
 * Zelfde onderdeel en teksten als in de app (TBV-TripleB_App).
 */
class ProfileTwoFactor extends Component
{
    /** Actie die wacht op je wachtwoord: enable, codes, regenerate of disable. */
    #[Locked]
    public ?string $pendingAction = null;

    public string $password = '';

    public string $code = '';

    #[Locked]
    public bool $showingRecoveryCodes = false;

    public function ask(string $action): void
    {
        if (! in_array($action, ['enable', 'codes', 'regenerate', 'disable'], true)) {
            return;
        }

        $this->pendingAction = $action;
        $this->reset('password');
        $this->resetErrorBag();
    }

    public function cancel(): void
    {
        $this->reset('pendingAction', 'password');
        $this->resetErrorBag();
    }

    /**
     * Bevestig met je wachtwoord en voer de gekozen actie uit.
     */
    public function confirmPassword(
        EnableTwoFactorAuthentication $enable,
        DisableTwoFactorAuthentication $disable,
        GenerateNewRecoveryCodes $regenerate,
    ): void {
        $this->resetErrorBag();
        $user = $this->user();

        if (! Hash::check($this->password, $user->password)) {
            throw ValidationException::withMessages(['password' => 'Dit wachtwoord klopt niet.']);
        }

        match ($this->pendingAction) {
            'enable' => $enable($user),
            'disable' => $disable($user),
            'regenerate' => $regenerate($user),
            default => null,
        };

        $this->showingRecoveryCodes = in_array($this->pendingAction, ['codes', 'regenerate'], true);
        $this->reset('pendingAction', 'password', 'code');
    }

    /**
     * Laatste stap van aanzetten: de code uit de authenticator-app.
     */
    public function confirmCode(ConfirmTwoFactorAuthentication $confirm): void
    {
        $this->resetErrorBag();

        try {
            $confirm($this->user(), preg_replace('/\s+/', '', $this->code));
        } catch (ValidationException) {
            throw ValidationException::withMessages(['code' => 'Deze code klopt niet. Probeer de nieuwste code uit je app.']);
        }

        $this->reset('code');
        $this->showingRecoveryCodes = true;
    }

    /**
     * Aanzetten afbreken voordat de code bevestigd is.
     */
    public function stopSetup(DisableTwoFactorAuthentication $disable): void
    {
        $user = $this->user();

        if (! $user->two_factor_confirmed_at) {
            $disable($user);
        }

        $this->reset('code');
    }

    public function hideRecoveryCodes(): void
    {
        $this->showingRecoveryCodes = false;
    }

    private function user(): User
    {
        /** @var User */
        return auth()->user()->fresh();
    }

    public function render()
    {
        $user = $this->user();
        $settingUp = $user->two_factor_secret !== null && $user->two_factor_confirmed_at === null;

        return view('livewire.profile.profile-two-factor', [
            'enabled' => $user->hasEnabledTwoFactorAuthentication(),
            'settingUp' => $settingUp,
            'qrCode' => $settingUp ? $user->twoFactorQrCodeSvg() : null,
            'setupKey' => $settingUp ? Fortify::currentEncrypter()->decrypt($user->two_factor_secret) : null,
            'recoveryCodes' => $this->showingRecoveryCodes && $user->two_factor_recovery_codes ? $user->recoveryCodes() : [],
        ]);
    }
}
