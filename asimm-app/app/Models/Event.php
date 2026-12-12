<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['title', 'start_date', 'end_date', 'schedule', 'location', 'description', 'link_url', 'link_label', 'image_path', 'is_published', 'created_by'])]
class Event extends Model
{
    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'is_published' => 'boolean',
        ];
    }

    // Adresse de l'image de l'événement (null s'il n'y en a pas)
    public function imageUrl(): ?string
    {
        return $this->image_path
            ? route('events.image', ['fichier' => basename($this->image_path)])
            : null;
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
