<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;

class EventController extends Controller
{
    public function index(Request $request)
    {
        // Page publique /calendrier.html : même méthode, autre route
        if ($request->routeIs('events.calendar')) {
            return $this->calendrierPublic();
        }

        $evenements = Event::with('creator')
            ->orderBy('start_date', 'desc')
            ->paginate(15);

        return view('admin.events.index', compact('evenements'));
    }

    public function create()
    {
        $evenement = null;
        return view('admin.events.create', compact('evenement'));
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'title'        => 'required|string|max:255',
            'start_date'   => 'required|date',
            'end_date'     => 'required|date|after_or_equal:start_date',
            'schedule'     => 'nullable|string|max:255',
            'location'     => 'nullable|string|max:255',
            'description'  => 'required|string',
            'link_url'     => 'nullable|url|max:255',
            'link_label'   => 'nullable|string|max:255',
            'image'        => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'is_published' => 'boolean',
        ]);

        $validatedData['created_by'] = auth()->id();
        $validatedData['is_published'] = $request->boolean('is_published');

        // Image : enregistrée dans storage/app/public/events
        unset($validatedData['image']);
        if ($request->hasFile('image')) {
            $validatedData['image_path'] = $request->file('image')->store('events', 'public');
        }

        Event::create($validatedData);

        return redirect()->route('admin.events.create')->with('success', 'Événement créé avec succès.');
    }

    public function show($id)
    {
        $evenement = Event::with('creator')->findOrFail($id);
        return view('admin.events.show', compact('evenement'));
    }

    public function edit($id)
    {
        $evenement = Event::findOrFail($id);
        return view('admin.events.edit', compact('evenement'));
    }

    public function update(Request $request, $id)
    {
        $validatedData = $request->validate([
            'title'        => 'required|string|max:255',
            'start_date'   => 'required|date',
            'end_date'     => 'required|date|after_or_equal:start_date',
            'schedule'     => 'nullable|string|max:255',
            'location'     => 'nullable|string|max:255',
            'description'  => 'required|string',
            'link_url'     => 'nullable|url|max:255',
            'link_label'   => 'nullable|string|max:255',
            'image'        => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'is_published' => 'boolean',
        ]);

        $validatedData['is_published'] = $request->boolean('is_published');
        unset($validatedData['image']);

        $evenement = Event::findOrFail($id);

        // Nouvelle image, ou case « Retirer l'image » cochée : l'ancienne image est effacée
        if ($request->hasFile('image') || $request->boolean('remove_image')) {
            if ($evenement->image_path) {
                Storage::disk('public')->delete($evenement->image_path);
            }

            $validatedData['image_path'] = $request->hasFile('image')
                ? $request->file('image')->store('events', 'public')
                : null;
        }

        $evenement->update($validatedData);

        return redirect()->route('admin.events.index')->with('success', 'Événement mis à jour avec succès.');
    }

    public function destroy($id)
    {
        $evenement = Event::findOrFail($id);

        // Efface aussi l'image de l'événement
        if ($evenement->image_path) {
            Storage::disk('public')->delete($evenement->image_path);
        }

        $evenement->delete();

        return redirect()->route('admin.events.index')->with('success', 'Événement supprimé avec succès.');
    }

    // Page publique : calendrier.html (dossier parent) rempli avec les événements publiés
    private function calendrierPublic()
    {
        $evenements = Event::where('is_published', true)->orderBy('start_date')->get();

        // À venir : la date de fin n'est pas encore passée. Passés : du plus récent au plus ancien.
        [$aVenir, $passes] = $evenements->partition(
            fn (Event $evenement) => ($evenement->end_date ?? $evenement->start_date)->gte(today())
        );
        $passes = $passes->sortByDesc('start_date')->values();

        // Événement à la une : le prochain événement à venir (s'il y en a un)
        $aLaUne = $aVenir->first();

        // Mini-calendrier : mois du prochain événement, sinon le mois en cours
        $mois = ($aLaUne?->start_date ?? today())->copy()->startOfMonth();
        $jour = $mois->copy()->startOfWeek(Carbon::SUNDAY);
        $dernierJour = $mois->copy()->endOfMonth()->endOfWeek(Carbon::SATURDAY);
        $jours = [];

        while ($jour->lte($dernierJour)) {
            $jours[] = [
                'date' => $jour->copy(),
                // Premier événement publié qui a lieu ce jour-là (du début à la fin)
                'evenement' => $evenements->first(
                    fn (Event $evenement) => $jour->betweenIncluded(
                        $evenement->start_date,
                        $evenement->end_date ?? $evenement->start_date
                    )
                ),
            ];
            $jour->addDay();
        }

        return view()->file(
            base_path('../calendrier.html'),
            compact('aVenir', 'passes', 'aLaUne', 'mois', 'jours')
        );
    }
}
