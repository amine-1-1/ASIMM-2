<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

// Site public : les pages HTML et le dossier "assets" sont à côté de asimm-app.
// Laravel les sert lui-même, donc le site complet fonctionne sur http://localhost:8000
// sans Live Server.
class SiteController extends Controller
{
    // Types de fichiers autorisés (extension => type envoyé au navigateur)
    private const TYPES = [
        'html' => 'text/html; charset=UTF-8',
        'css' => 'text/css; charset=UTF-8',
        'js' => 'text/javascript; charset=UTF-8',
        'json' => 'application/json',
        'map' => 'application/json',
        'webp' => 'image/webp',
        'png' => 'image/png',
        'jpg' => 'image/jpeg',
        'jpeg' => 'image/jpeg',
        'gif' => 'image/gif',
        'svg' => 'image/svg+xml',
        'ico' => 'image/x-icon',
        'woff' => 'font/woff',
        'woff2' => 'font/woff2',
        'ttf' => 'font/ttf',
    ];

    // Page statique : index.html, membership.html, career.html...
    public function page(string $page = 'index.html'): BinaryFileResponse
    {
        return $this->fichier($this->racine(), $page);
    }

    // Fichier du dossier assets : CSS, JavaScript, images, polices
    public function asset(string $path): BinaryFileResponse
    {
        return $this->fichier($this->racine().DIRECTORY_SEPARATOR.'assets', $path);
    }

    // Image d'un événement, envoyée depuis l'administration (storage/app/public/events)
    public function imageEvenement(string $fichier): BinaryFileResponse
    {
        return $this->fichier(Storage::disk('public')->path('events'), $fichier);
    }

    // Dossier du site public (le dossier parent de asimm-app)
    private function racine(): string
    {
        return dirname(base_path());
    }

    private function fichier(string $dossier, string $chemin): BinaryFileResponse
    {
        $dossier = realpath($dossier);
        $fichier = $dossier ? realpath($dossier.DIRECTORY_SEPARATOR.$chemin) : false;
        $extension = strtolower(pathinfo((string) $fichier, PATHINFO_EXTENSION));

        // Le fichier doit exister, rester dans le dossier prévu et avoir un type autorisé
        abort_unless(
            $fichier
            && is_file($fichier)
            && str_starts_with($fichier, $dossier.DIRECTORY_SEPARATOR)
            && isset(self::TYPES[$extension]),
            404
        );

        return response()->file($fichier, ['Content-Type' => self::TYPES[$extension]]);
    }
}
