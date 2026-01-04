<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class ObjectifGlobal extends Model
{
    use SoftDeletes;
    use HasFactory;

    protected $table = 'objectifs_globaux';

    protected $fillable = [
        'code',
        'papa_id',
        'intitule',
        'description',
        'date_debut',
        'date_fin',
        'statut',
        'ordre',
        'avancement_physique',
        'avancement_financier',
        'metadata',
    ];

    protected function casts(): array
    {
        return [
            'date_debut' => 'date',
            'date_fin' => 'date',
            'avancement_physique' => 'decimal:2',
            'avancement_financier' => 'decimal:2',
            'metadata' => 'array',
        ];
    }

    /**
     * PAPA auquel appartient cet objectif
     */
    public function papa(): BelongsTo
    {
        return $this->belongsTo(Papa::class);
    }

    /**
     * Axes stratégiques de cet objectif
     */
    public function axesStrategiques(): HasMany
    {
        return $this->hasMany(AxeStrategique::class);
    }

    /**
     * KPI associés
     */
    public function kpis(): MorphMany
    {
        return $this->morphMany(Kpi::class, 'rattachable');
    }

    /**
     * Documents associés
     */
    public function documents(): MorphMany
    {
        return $this->morphMany(Document::class, 'rattachable');
    }

    /**
     * Preuves associées
     */
    public function preuves(): MorphMany
    {
        return $this->morphMany(Preuve::class, 'rattachable');
    }

    /**
     * Validations
     */
    public function validations(): MorphMany
    {
        return $this->morphMany(Validation::class, 'validable');
    }
}
