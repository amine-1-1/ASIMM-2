<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Événements
            </h2>
            {{-- Bouton réservé aux administrateurs --}}
            @if ($user->isAdmin())
                <a href="{{ route('admin.events.create') }}" class="asimm-btn-new">
                    <i class="bi bi-plus-lg"></i> Nouvel événement
                </a>
            @endif
        </div>
    </x-slot>

    <div class="py-12 asimm-events">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">

            {{-- Une carte par événement (même style que la liste de l'administration) --}}
            @forelse ($evenements as $evenement)
                @php
                    // Dates en français
                    $debut = $evenement->start_date->locale('fr');
                    $fin = ($evenement->end_date ?? $evenement->start_date)->locale('fr');

                    // Mois abrégé pour le bloc orange : "janv." -> "JANV"
                    $mois = \Illuminate\Support\Str::upper(rtrim($debut->isoFormat('MMM'), '.'));

                    // Texte de la date : "28 janvier 2026", "2–4 décembre 2026" ou "31 octobre – 2 novembre 2026"
                    if ($debut->isSameDay($fin)) {
                        $dateTexte = $debut->isoFormat('D MMMM YYYY');
                    } elseif ($debut->isSameMonth($fin)) {
                        $dateTexte = $debut->isoFormat('D') . '–' . $fin->isoFormat('D MMMM YYYY');
                    } else {
                        $dateTexte = $debut->isoFormat('D MMMM') . ' – ' . $fin->isoFormat('D MMMM YYYY');
                    }

                    // Passé quand la date de fin est avant aujourd'hui
                    $estPasse = $fin->lt(today());
                @endphp

                <div class="event-item {{ $estPasse ? 'is-past' : '' }}">
                    {{-- Bloc orange : jour et mois --}}
                    <div class="event-date">
                        <span class="day">{{ $debut->format('d') }}</span>
                        <span class="month">{{ $mois }}</span>
                    </div>

                    <div class="event-content">
                        <div class="event-top">
                            <div>
                                <span class="event-label {{ $estPasse ? 'past' : '' }}">
                                    {{ $estPasse ? 'Passé' : 'À venir' }}
                                </span>
                                {{-- Les brouillons sont visibles seulement par les administrateurs --}}
                                @unless ($evenement->is_published)
                                    <span class="badge-draft">Brouillon</span>
                                @endunless
                            </div>

                            {{-- Actions réservées aux administrateurs --}}
                            @if ($user->isAdmin())
                                <div class="event-actions">
                                    <a href="{{ route('admin.events.edit', $evenement->id) }}">
                                        <i class="bi bi-pencil"></i> Modifier
                                    </a>
                                    <form method="POST" action="{{ route('admin.events.destroy', $evenement->id) }}"
                                          onsubmit="return confirm(@js('Supprimer « '.$evenement->title.' » ?'));">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"><i class="bi bi-trash"></i> Supprimer</button>
                                    </form>
                                </div>
                            @endif
                        </div>

                        <h3>{{ $evenement->title }}</h3>

                        <div class="event-meta">
                            <span>
                                <i class="bi bi-clock"></i>
                                {{ $dateTexte }}@if ($evenement->schedule) ({{ $evenement->schedule }})@endif
                            </span>
                            @if ($evenement->location)
                                <span><i class="bi bi-geo-alt"></i> {{ $evenement->location }}</span>
                            @endif
                        </div>

                        <p class="event-description">{{ $evenement->description }}</p>

                        @if ($evenement->link_url)
                            <a href="{{ $evenement->link_url }}" class="btn-event" target="_blank" rel="noopener">
                                {{ $evenement->link_label ?: 'Détails / Inscription' }} <i class="bi bi-arrow-right"></i>
                            </a>
                        @endif
                    </div>
                </div>
            @empty
                <div class="events-empty">
                    <i class="bi bi-calendar-x"></i>
                    Aucun événement disponible pour le moment.
                </div>
            @endforelse

            {{-- Pagination --}}
            <div class="mt-6">
                {{ $evenements->links() }}
            </div>

        </div>
    </div>
</x-app-layout>
