<section class="pool-felt overflow-hidden rounded-3xl border border-slate-700/80 p-5 shadow-xl">
    <div class="flex items-center gap-4">
        <img src="{{ $this->photoUrl() }}" alt="{{ $user->displayName() }}" class="h-20 w-20 shrink-0 rounded-full border-2 border-white/30 object-cover object-top">
        <div class="min-w-0">
            <h2 class="truncate text-2xl font-black tracking-tight">{{ $user->displayName() }}</h2>
            <p class="truncate text-sm text-slate-200">{{ $user->name }}@if ($user->profile?->city) · {{ $user->profile->city }}@endif</p>
        </div>
    </div>

    <div class="mt-4 flex flex-wrap items-center gap-2">
        <label class="cursor-pointer rounded-full bg-white/15 px-4 py-2 text-sm font-semibold hover:bg-white/25">
            <span wire:loading.remove wire:target="photo">📷 Foto wijzigen</span>
            <span wire:loading wire:target="photo">Foto opslaan…</span>
            <input type="file" accept="image/*" wire:model="photo" class="sr-only">
        </label>
        @if ($user->profile_photo_path)
            <button type="button" wire:click="removePhoto" wire:confirm="Je eigen foto verwijderen en de standaardfoto terugzetten?"
                    class="rounded-full px-4 py-2 text-sm font-semibold text-slate-200 hover:bg-white/10">Standaardfoto terugzetten</button>
        @endif
    </div>
    @error('photo')
        <p class="mt-2 text-sm text-red-300">{{ $message }}</p>
    @enderror
</section>
