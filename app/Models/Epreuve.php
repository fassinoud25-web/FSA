<?php

namespace App\Models;

use Database\Factories\EpreuveFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class Epreuve extends Model
{
    /** @use HasFactory<EpreuveFactory> */
    use HasFactory;

    protected $fillable = [
        'filiere_matiere_id',
        'titre',
        'annee',
        'fichier',
        'nom_original',
    ];

    protected function casts(): array
    {
        return [
            'annee' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::deleting(function (Epreuve $epreuve): void {
            Storage::disk(config('epreuves.disk'))->delete($epreuve->fichier);
        });
    }

    public function association(): BelongsTo
    {
        return $this->belongsTo(FiliereMatiere::class, 'filiere_matiere_id', 'id');
    }
}
