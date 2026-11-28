<?php

namespace App\Models;

use Database\Factories\MatiereFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class Matiere extends Model
{
    /** @use HasFactory<MatiereFactory> */
    use HasFactory;

    protected $fillable = [
        'nom',
        'code',
        'description',
    ];

    public function filieres(): BelongsToMany
    {
        return $this->belongsToMany(Filiere::class, 'filiere_matiere')
            ->using(FiliereMatiere::class)
            ->withPivot('id');
    }

    public function associations(): HasMany
    {
        return $this->hasMany(FiliereMatiere::class);
    }

    public function epreuves(): HasManyThrough
    {
        return $this->hasManyThrough(
            Epreuve::class,
            FiliereMatiere::class,
            'matiere_id',
            'filiere_matiere_id',
        );
    }
}
