<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Kpi extends Model
{
    use SoftDeletes;
    use HasFactory;

    protected $fillable = [
        'code',
        'intitule',
        'description',
        'rattachable_type',
        'rattachable_id',
        'type',
        'methode_calcul',
        'source_donnees',
        'periodicite_mesure',
        'valeur_cible',
        'valeur_actuelle',
        'valeur_baseline',
        'seuil_alerte_bas',
        'seuil_alerte_haut',
        'responsable_suivi_id',
        'statut',
        'calcul_automatique',
        'valeurs_historiques',
        'metadata',
    ];

    protected function casts(): array
    {
        return [
            'valeur_cible' => 'decimal:2',
            'valeur_actuelle' => 'decimal:2',
            'valeur_baseline' => 'decimal:2',
            'seuil_alerte_bas' => 'decimal:2',
            'seuil_alerte_haut' => 'decimal:2',
            'calcul_automatique' => 'boolean',
            'valeurs_historiques' => 'array',
            'metadata' => 'array',
        ];
    }

    /**
     * Rattachement polymorphique (ObjectifGlobal, AxeStrategique, ActionPrioritaire, Activite)
     */
    public function rattachable(): MorphTo
    {
        return $this->morphTo();
    }

    /**
     * Responsable du suivi du KPI
     */
    public function responsableSuivi(): BelongsTo
    {
        return $this->belongsTo(User::class, 'responsable_suivi_id');
    }
}
