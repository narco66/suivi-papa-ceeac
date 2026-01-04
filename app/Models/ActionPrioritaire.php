<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class ActionPrioritaire extends Model
{
    use SoftDeletes;
    use HasFactory;

    protected $table = 'actions_prioritaires';

    protected $fillable = [
        'code',
        'axe_strategique_id',
        'structure_id',
        'intitule',
        'description',
        'responsable_id',
        'priorite',
        'date_debut_prevu',
        'date_fin_prevu',
        'statut',
        'ordre',
        'avancement_physique',
        'avancement_financier',
        'cout_total_estime',
        'budget_execute',
        'metadata',
    ];

    protected function casts(): array
    {
        return [
            'date_debut_prevu' => 'date',
            'date_fin_prevu' => 'date',
            'avancement_physique' => 'decimal:2',
            'avancement_financier' => 'decimal:2',
            'cout_total_estime' => 'decimal:2',
            'budget_execute' => 'decimal:2',
            'metadata' => 'array',
        ];
    }

    public function axeStrategique(): BelongsTo
    {
        return $this->belongsTo(AxeStrategique::class);
    }

    public function structure(): BelongsTo
    {
        return $this->belongsTo(Structure::class);
    }

    public function responsable(): BelongsTo
    {
        return $this->belongsTo(User::class, 'responsable_id');
    }

    public function activites(): HasMany
    {
        return $this->hasMany(Activite::class);
    }

    public function kpis(): MorphMany
    {
        return $this->morphMany(Kpi::class, 'rattachable');
    }

    public function documents(): MorphMany
    {
        return $this->morphMany(Document::class, 'rattachable');
    }

    public function preuves(): MorphMany
    {
        return $this->morphMany(Preuve::class, 'rattachable');
    }

    public function validations(): MorphMany
    {
        return $this->morphMany(Validation::class, 'validable');
    }

    public function alertes(): MorphMany
    {
        return $this->morphMany(Alerte::class, 'rattachable');
    }
}
