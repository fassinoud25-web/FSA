<?php

namespace App\Models;

use App\Enums\Niveau;
use Database\Factories\EpreuveFactory;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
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
        'niveau',
        'fichier',
        'nom_original',
    ];

    protected function casts(): array
    {
        return [
            'annee' => 'integer',
            'niveau' => Niveau::class,
        ];
    }

    protected static function booted(): void
    {
        static::deleting(function (Epreuve $epreuve): void {
            Storage::disk(config('epreuves.disk'))->delete($epreuve->fichier);
        });
    }

    #[Scope]
    protected function pourNiveau(Builder $query, Niveau $niveau): void
    {
        $query->where('niveau', $niveau->value);
    }

    public function association(): BelongsTo
    {
        return $this->belongsTo(FiliereMatiere::class, 'filiere_matiere_id', 'id');
    }
}
