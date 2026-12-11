<section>
    <div class="mb-4 flex gap-2 overflow-x-auto pb-1">
        @foreach ($columns as $column => $label)
            <button type="button" wire:key="sort-{{ $column }}" wire:click="sort('{{ $column }}')"
                @class([
                    'shrink-0 rounded-full border px-4 py-2 text-sm font-semibold',
                    'border-blue bg-blue/15 text-blue' => $sortBy === $column,
                    'border-slate-700 bg-panel text-slate-300 hover:text-slate-100' => $sortBy !== $column,
                ])>{{ $label }}</button>
        @endforeach
    </div>

    <div class="rounded-3xl border border-slate-700 bg-panel/90 p-2" wire:loading.class="opacity-60">
        @forelse ($this->players as $player)
            <a href="{{ route('team', ['speler' => $player->username]) }}" wire:navigate wire:key="standing-{{ $player->id }}"
               @class([
                   'flex items-center gap-3 border-b border-slate-700/70 px-2 py-3 last:border-0 hover:bg-panel2/50',
                   'rounded-xl bg-blue/10' => auth()->id() === $player->id,
               ])>
                <span @class(['w-6 text-center font-black tabular-nums', 'text-blue' => $loop->iteration <= 3, 'text-muted' => $loop->iteration > 3])>{{ $loop->iteration }}</span>
                <img src="{{ $player->profile_photo_path ? $player->profile_photo_url : ($player->profile?->image_path ? asset('storage/'.$player->profile->image_path) : $player->profile_photo_url) }}"
                     alt="" loading="lazy" class="h-10 w-10 shrink-0 rounded-full object-cover object-top">
                <div class="min-w-0 flex-1">
                    <p class="truncate font-bold">{{ $player->displayName() }}</p>
                    <p class="text-xs text-muted">
                        {{ (int) $player->completed_played }} gespeeld · {{ (int) $player->completed_won }} 👑 · {{ (int) $player->completed_cups }} 🏆
                    </p>
                </div>
                <div class="text-right">
                    <p class="text-xl font-black tabular-nums">{{ (int) $player->completed_points }}</p>
                    <p class="text-xs text-muted">gem. {{ number_format((float) $player->completed_average, 2, ',', '.') }}</p>
                </div>
            </a>
        @empty
            <p class="p-4 text-center text-sm text-muted">Nog geen spelers.</p>
        @endforelse
    </div>
</section>
