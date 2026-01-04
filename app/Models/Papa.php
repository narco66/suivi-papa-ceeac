<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Papa extends Model
{
    use SoftDeletes;
    use HasFactory;

    protected $fillable = [
        'annee',
        'version',
        'intitule',
        'description',
        'statut',
        'date_validation',
        'date_verrouillage',
        'date_cloture',
        'createur_id',
        'validations',
        'metadata',
    ];

    protected function casts(): array
    {
        return [
            'annee' => 'integer',
            'date_validation' => 'datetime',
            'date_verrouillage' => 'datetime',
            'date_cloture' => 'datetime',
            'validations' => 'array',
            'metadata' => 'array',
        ];
    }

    /**
     * Créateur du PAPA
     */
    public function createur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'createur_id');
    }

    /**
     * Objectifs globaux du PAPA
     */
    public function objectifsGlobaux(): HasMany
    {
        return $this->hasMany(ObjectifGlobal::class);
    }

    /**
     * Documents associés au PAPA
     */
    public function documents(): MorphMany
    {
        return $this->morphMany(Document::class, 'rattachable');
    }

    /**
     * Validations du PAPA
     */
    public function validations(): MorphMany
    {
        return $this->morphMany(Validation::class, 'validable');
    }

    /**
     * Vérifie si le PAPA est verrouillé
     */
    public function isLocked(): bool
    {
        return $this->statut === 'verrouille';
    }

    /**
     * Vérifie si le PAPA peut être modifié
     */
    public function canBeModified(): bool
    {
        return !in_array($this->statut, ['verrouille', 'archive']);
    }
}
