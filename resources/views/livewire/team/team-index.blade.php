<div>
    <x-heading.main>{{ __('Team') }}</x-heading.main>

    @if ($this->players->isEmpty())
        <p class="rounded-3xl border border-slate-700 bg-panel p-6 text-center text-muted">Nog geen spelers.</p>
    @else
        @php
            $player = $this->currentPlayer;
            $stats = $this->statistics;
        @endphp

        {{-- Spelerskeuze: vorige / keuzelijst / volgende --}}
        <div class="mb-5 flex items-center gap-2">
            <button type="button" wire:click="step(-1)" aria-label="Vorige speler"
                    class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl border border-slate-700 bg-panel2 text-slate-200 hover:bg-slate-700">
                <x-lucide-chevron-left class="h-5 w-5"/>
            </button>

            <div class="relative min-w-0 flex-1" x-data="{ open: false }" @click.outside="open = false" @keydown.escape="open = false">
                <button type="button" @click="open = ! open"
                        class="flex h-12 w-full items-center gap-3 rounded-2xl border border-slate-700 bg-panel2 px-2 pe-4 text-left hover:bg-slate-700">
                    <img src="{{ $this->photoUrl($player) }}" alt="" class="h-8 w-8 shrink-0 rounded-full object-cover object-top">
                    <span class="flex-1 truncate font-bold">{{ $player->username }}</span>
                    <span class="text-xs text-muted tabular-nums">{{ $this->players->search(fn ($p) => $p->is($player)) + 1 }} / {{ $this->players->count() }}</span>
                    <x-lucide-chevron-down class="h-4 w-4 text-muted transition" ::class="open && 'rotate-180'"/>
                </button>

                <div x-show="open" x-cloak x-transition.origin.top
                     class="absolute inset-x-0 top-full z-20 mt-2 max-h-80 overflow-y-auto rounded-2xl border border-slate-700 bg-panel p-1.5 shadow-xl shadow-black/40">
                    @foreach ($this->players as $teamPlayer)
                        <button type="button" wire:key="pick-{{ $teamPlayer->id }}"
                                wire:click="selectPlayer('{{ $teamPlayer->username }}')" @click="open = false"
                                @class([
                                    'flex w-full items-center gap-3 rounded-xl px-2.5 py-2 text-left text-sm font-semibold',
                                    'bg-blue/15 text-blue' => $teamPlayer->is($player),
                                    'text-slate-200 hover:bg-panel2' => ! $teamPlayer->is($player),
                                ])>
                            <img src="{{ $this->photoUrl($teamPlayer) }}" alt="" loading="lazy" class="h-8 w-8 shrink-0 rounded-full object-cover object-top">
                            <span class="truncate">{{ $teamPlayer->username }}</span>
                        </button>
                    @endforeach
                </div>
            </div>

            <button type="button" wire:click="step(1)" aria-label="Volgende speler"
                    class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl border border-slate-700 bg-panel2 text-slate-200 hover:bg-slate-700">
                <x-lucide-chevron-right class="h-5 w-5"/>
            </button>
        </div>

        <div class="grid gap-5 lg:grid-cols-[minmax(0,1fr)_20rem]" wire:loading.class="opacity-60">
            {{-- Hoofdkolom --}}
            <main class="min-w-0 space-y-5">
                {{-- Profiel --}}
                <section class="pool-felt overflow-hidden rounded-3xl border border-slate-700/80 shadow-xl sm:flex">
                    <img src="{{ $this->photoUrl($player) }}" alt="{{ $player->username }}"
                         class="aspect-square w-full object-cover object-top sm:w-64 sm:shrink-0">
                    <div class="min-w-0 p-5">
                        <h2 class="truncate text-3xl font-black tracking-tight">{{ $player->username }}</h2>
                        <p class="truncate text-sm text-slate-200">{{ $player->name }}@if ($player->profile?->city) · {{ $player->profile->city }}@endif</p>
                        @if ($stats['rank'])
                            <p class="mt-1 text-sm font-semibold text-cyan-100">#{{ $stats['rank'] }} van {{ $stats['players_ranked'] }} in de stand</p>
                        @endif

                        @if ($player->profile && trim(strip_tags((string) $player->profile->body)) !== '')
                            <div class="prose prose-invert prose-sm mt-4 max-w-none text-slate-200">{!! $player->profile->body !!}</div>
                        @endif

                        @if (auth()->id() === $player->id)
                            <a href="{{ route('profile.show') }}" wire:navigate
                               class="mt-4 inline-flex rounded-full bg-white/15 px-4 py-2 text-sm font-semibold hover:bg-white/25">
                                {{ __('Edit Profile') }}
                            </a>
                        @endif
                    </div>
                </section>

                {{-- Vorm --}}
                @if ($stats['form']->isNotEmpty())
                    <section class="rounded-3xl border border-slate-700 bg-panel/90 p-4">
                        <h2 class="mb-1 font-bold">Vorm</h2>
                        <p class="mb-3 text-xs text-muted">Eindplaats in {{ $stats['form']->count() === 1 ? 'de laatste wedstrijd' : 'de laatste '.$stats['form']->count().' wedstrijden' }}, nieuwste links</p>
                        <div class="flex flex-wrap gap-1.5">
                            @foreach ($stats['form'] as $result)
                                <span wire:key="form-{{ $loop->index }}" title="{{ $result['place'] }}e van {{ $result['players'] }}"
                                      @class([
                                          'flex h-9 min-w-9 items-center justify-center rounded-xl px-1.5 text-sm font-black tabular-nums',
                                          'bg-blue text-white' => $result['is_winner'],
                                          'bg-amber-400 text-slate-900' => $result['is_cup'],
                                          'bg-panel2 text-slate-200' => ! $result['is_winner'] && ! $result['is_cup'],
                                      ])>{{ $result['is_winner'] ? '👑' : ($result['is_cup'] ? '🏆' : $result['place']) }}</span>
                            @endforeach
                        </div>
                    </section>
                @endif

                {{-- Laatste wedstrijden --}}
                @if ($stats['recent']->isNotEmpty())
                    <section class="rounded-3xl border border-slate-700 bg-panel/90 p-4">
                        <h2 class="mb-2 font-bold">Laatste wedstrijden</h2>
                        @foreach ($stats['recent'] as $gamePlayer)
                            <div wire:key="recent-{{ $gamePlayer->id }}" class="flex items-center gap-3 border-b border-slate-700/70 py-2.5 text-sm last:border-0">
                                <span class="flex-1 text-slate-300">{{ ucfirst($gamePlayer->game->date->translatedFormat('D j M Y')) }}</span>
                                <span class="text-muted">{{ $gamePlayer->finishingPlace($gamePlayer->game->game_players_count) }}e van {{ $gamePlayer->game->game_players_count }}</span>
                                <b class="w-12 text-right tabular-nums">{{ $gamePlayer->points }} pt</b>
                            </div>
                        @endforeach
                    </section>
                @elseif ($stats['played'] === 0)
                    <p class="rounded-3xl border border-slate-700 bg-panel p-6 text-center text-muted">Nog geen wedstrijden gespeeld{{ $year ? ' in '.$year : '' }}.</p>
                @endif
            </main>

            {{-- Zijbalk --}}
            <aside class="space-y-4">
                @if ($this->years->count() > 1)
                    <div class="flex gap-2 overflow-x-auto pb-1 lg:flex-wrap">
                        <button type="button" wire:click="selectYear(null)" @class(['shrink-0 rounded-full border px-4 py-2 text-sm font-semibold', 'border-blue bg-blue/15 text-blue' => $year === null, 'border-slate-700 bg-panel text-slate-300' => $year !== null])>Alles</button>
                        @foreach ($this->years as $playedYear)
                            <button type="button" wire:key="year-{{ $playedYear }}" wire:click="selectYear({{ $playedYear }})" @class(['shrink-0 rounded-full border px-4 py-2 text-sm font-semibold', 'border-blue bg-blue/15 text-blue' => $year === $playedYear, 'border-slate-700 bg-panel text-slate-300' => $year !== $playedYear])>{{ $playedYear }}</button>
                        @endforeach
                    </div>
                @endif

                <div class="grid grid-cols-3 gap-2">
                    @foreach ([
                        ['label' => 'Punten', 'value' => $stats['points']],
                        ['label' => 'Gespeeld', 'value' => $stats['played']],
                        ['label' => 'Gem. punten', 'value' => number_format($stats['average_points'], 2, ',', '.')],
                        ['label' => '👑 Gewonnen', 'value' => $stats['won']],
                        ['label' => 'Winst %', 'value' => $stats['win_percentage'].'%'],
                        ['label' => '🏆 Bekers', 'value' => $stats['cups']],
                        ['label' => 'Gem. plek', 'value' => $stats['average_place'] !== null ? number_format($stats['average_place'], 1, ',', '.') : '–'],
                        ['label' => 'Beste plek', 'value' => $stats['best_place'] ? $stats['best_place'].'e' : '–'],
                        ['label' => 'Plek stand', 'value' => $stats['rank'] ? '#'.$stats['rank'] : '–'],
                    ] as $tile)
                        <div wire:key="tile-{{ $loop->index }}" class="rounded-2xl border border-slate-700 bg-gradient-to-b from-panel2 to-panel p-3 text-center">
                            <p class="text-2xl font-black tabular-nums">{{ $tile['value'] }}</p>
                            <p class="text-xs text-muted">{{ $tile['label'] }}</p>
                        </div>
                    @endforeach
                </div>
            </aside>
        </div>
    @endif
</div>
