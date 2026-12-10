{{-- Mijn profiel: zelfde onderdelen, volgorde en teksten als in de app --}}
<x-app-layout title="Mijn profiel">
    <div class="mx-auto max-w-2xl space-y-4">
        <x-heading.main>Mijn profiel</x-heading.main>

        <livewire:profile.profile-photo/>
        <livewire:profile.profile-details/>
        <livewire:profile.profile-password/>
        <livewire:profile.profile-two-factor/>
        <livewire:profile.profile-passkeys/>
        <livewire:profile.profile-sessions/>
        <livewire:profile.profile-delete/>
    </div>
</x-app-layout>
