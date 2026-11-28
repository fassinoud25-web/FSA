<?php

namespace App\Models;

use Database\Factories\FiliereFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class Filiere extends Model
{
    /** @use HasFactory<FiliereFactory> */
    use HasFactory;

    protected $fillable = [
        'nom',
        'slug',
        'description',
    ];

    public function matieres(): BelongsToMany
    {
        return $this->belongsToMany(Matiere::class, 'filiere_matiere')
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
            'filiere_id',
            'filiere_matiere_id',
        );
    }
}
