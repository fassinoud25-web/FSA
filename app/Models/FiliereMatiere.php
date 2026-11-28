<?php

namespace App\Models;

use Database\Factories\FiliereMatiereFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\Pivot;

/**
 * @use HasFactory<FiliereMatiereFactory>
 */
class FiliereMatiere extends Pivot
{
    use HasFactory;

    protected $table = 'filiere_matiere';

    public $incrementing = true;

    public $timestamps = false;

    protected $fillable = [
        'filiere_id',
        'matiere_id',
    ];

    public function filiere(): BelongsTo
    {
        return $this->belongsTo(Filiere::class);
    }

    public function matiere(): BelongsTo
    {
        return $this->belongsTo(Matiere::class);
    }

    public function epreuves(): HasMany
    {
        return $this->hasMany(Epreuve::class, 'filiere_matiere_id', 'id');
    }
}
