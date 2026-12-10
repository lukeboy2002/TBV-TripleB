<?php

namespace App\Livewire\Profile;

use App\Models\User;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\WithFileUploads;

/**
 * Profiel, onderdeel Foto: eigen foto kiezen of terug naar de standaardfoto (members/…).
 * Zelfde onderdeel en teksten als in de app (TBV-TripleB_App).
 */
class ProfilePhoto extends Component
{
    use WithFileUploads;

    /** Map met zelf gekozen foto's; alleen hieruit wordt ooit iets verwijderd (gelijk aan de app). */
    public const DIRECTORY = 'profile-photos';

    public ?TemporaryUploadedFile $photo = null;

    /**
     * Zodra een foto gekozen is, wordt hij meteen je nieuwe profielfoto.
     */
    public function updatedPhoto(): void
    {
        $this->validate([
            'photo' => ['required', 'image', 'max:12288'],
        ], [
            'photo.image' => 'Dit is geen foto.',
            'photo.max' => 'De foto is te groot (max. 12 MB).',
        ]);

        $user = $this->user();
        $previous = $user->profile_photo_path;

        $user->forceFill([
            'profile_photo_path' => $this->photo->storePublicly(self::DIRECTORY, ['disk' => 'public']),
        ])->save();

        $this->deleteOwnPhoto($previous);
        $this->reset('photo');
        $this->dispatch('profile-updated');
    }

    public function removePhoto(): void
    {
        $user = $this->user();
        $previous = $user->profile_photo_path;

        $user->forceFill(['profile_photo_path' => null])->save();

        $this->deleteOwnPhoto($previous);
        $this->dispatch('profile-updated');
    }

    public function photoUrl(): string
    {
        $user = $this->user();

        if ($user->profile_photo_path) {
            return $user->profile_photo_url;
        }

        return $user->profile?->image_path
            ? asset('storage/'.$user->profile->image_path)
            : $user->profile_photo_url;
    }

    /**
     * Verwijdert alleen een eigen foto, nooit de standaardfoto in members/.
     */
    private function deleteOwnPhoto(?string $path): void
    {
        if ($path !== null && str_starts_with($path, self::DIRECTORY.'/')) {
            Storage::disk('public')->delete($path);
        }
    }

    private function user(): User
    {
        /** @var User */
        return auth()->user()->fresh('profile');
    }

    public function render()
    {
        return view('livewire.profile.profile-photo', ['user' => $this->user()]);
    }
}
