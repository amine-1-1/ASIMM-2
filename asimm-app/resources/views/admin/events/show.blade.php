<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ $evenement->title }}
            </h2>
            <a href="{{ route('admin.events.edit', $evenement->id) }}" class="asimm-btn-new">
                Modifier l’événement
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6 space-y-4">
                @if ($evenement->imageUrl())
                    <img src="{{ $evenement->imageUrl() }}" alt="{{ $evenement->title }}" class="w-full max-h-72 object-cover rounded-md">
                @endif
                <p><strong>Date :</strong> {{ $evenement->start_date->format('d/m/Y') }} – {{ $evenement->end_date->format('d/m/Y') }}</p>
                @if ($evenement->schedule)
                    <p><strong>Horaire :</strong> {{ $evenement->schedule }}</p>
                @endif
                @if ($evenement->location)
                    <p><strong>Lieu :</strong> {{ $evenement->location }}</p>
                @endif
                <p><strong>Statut :</strong> {{ $evenement->is_published ? 'Publié' : 'Brouillon' }}</p>
                <div>
                    <h3 class="font-semibold">Description</h3>
                    <p class="mt-2 whitespace-pre-line">{{ $evenement->description }}</p>
                </div>
                @if ($evenement->link_url)
                    <p>
                        <strong>Lien :</strong>
                        <a class="text-blue-600 underline" href="{{ $evenement->link_url }}" target="_blank" rel="noopener">
                            {{ $evenement->link_label ?: $evenement->link_url }}
                        </a>
                    </p>
                @endif
                <a href="{{ route('admin.events.index') }}" class="text-sm text-gray-600 hover:underline">
                    Retour aux événements
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
