<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Preuve extends Model
{
    use SoftDeletes;
    use HasFactory;

    protected $fillable = [
        'intitule',
        'description',
        'rattachable_type',
        'rattachable_id',
        'type',
        'document_id',
        'auteur_depot_id',
        'statut',
        'niveau_confidentialite',
        'commentaire_validation',
        'validateur_id',
        'date_validation',
        'version',
        'metadata',
    ];

    protected function casts(): array
    {
        return [
            'date_validation' => 'datetime',
            'metadata' => 'array',
        ];
    }

    /**
     * Rattachement polymorphique (Activite, Tache, ActionPrioritaire, AxeStrategique, ObjectifGlobal, Kpi, Validation)
     */
    public function rattachable(): MorphTo
    {
        return $this->morphTo();
    }

    /**
     * Document associé dans la GED
     */
    public function document(): BelongsTo
    {
        return $this->belongsTo(Document::class);
    }

    /**
     * Auteur du dépôt
     */
    public function auteurDepot(): BelongsTo
    {
        return $this->belongsTo(User::class, 'auteur_depot_id');
    }

    /**
     * Validateur de la preuve
     */
    public function validateur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'validateur_id');
    }
}
