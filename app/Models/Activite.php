<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Activite extends Model
{
    use SoftDeletes;
    use HasFactory;

    protected $table = 'activites';

    protected $fillable = [
        'code',
        'action_prioritaire_id',
        'direction_id',
        'intitule',
        'description',
        'responsable_operationnel_id',
        'date_debut_prevu',
        'date_fin_prevu',
        'date_debut_reel',
        'date_fin_reel',
        'duree_estimee_jours',
        'priorite',
        'statut',
        'cout_estime_total',
        'devise',
        'source_financement',
        'source_financement_detail',
        'exercice_budgetaire',
        'budget_personnel',
        'budget_fonctionnement',
        'budget_investissement',
        'budget_prestations',
        'budget_autres',
        'montant_engage',
        'montant_realise',
        'taux_execution_financiere',
        'avancement_physique',
        'preuve_requise',
        'preuve_validee',
        'justification_non_chiffrage',
        'metadata',
    ];

    protected function casts(): array
    {
        return [
            'date_debut_prevu' => 'date',
            'date_fin_prevu' => 'date',
            'date_debut_reel' => 'date',
            'date_fin_reel' => 'date',
            'duree_estimee_jours' => 'integer',
            'exercice_budgetaire' => 'integer',
            'cout_estime_total' => 'decimal:2',
            'budget_personnel' => 'decimal:2',
            'budget_fonctionnement' => 'decimal:2',
            'budget_investissement' => 'decimal:2',
            'budget_prestations' => 'decimal:2',
            'budget_autres' => 'decimal:2',
            'montant_engage' => 'decimal:2',
            'montant_realise' => 'decimal:2',
            'taux_execution_financiere' => 'decimal:2',
            'avancement_physique' => 'decimal:2',
            'preuve_requise' => 'boolean',
            'preuve_validee' => 'boolean',
            'metadata' => 'array',
        ];
    }

    public function actionPrioritaire(): BelongsTo
    {
        return $this->belongsTo(ActionPrioritaire::class);
    }

    public function direction(): BelongsTo
    {
        return $this->belongsTo(Structure::class, 'direction_id');
    }

    public function responsableOperationnel(): BelongsTo
    {
        return $this->belongsTo(User::class, 'responsable_operationnel_id');
    }

    public function taches(): HasMany
    {
        return $this->hasMany(Tache::class);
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
