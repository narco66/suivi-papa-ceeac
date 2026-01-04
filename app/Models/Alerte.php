<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Alerte extends Model
{
    use SoftDeletes;
    use HasFactory;

    protected $fillable = [
        'code',
        'titre',
        'description',
        'rattachable_type',
        'rattachable_id',
        'type',
        'niveau_criticite',
        'statut',
        'detection_automatique',
        'auteur_id',
        'responsable_traitement_id',
        'date_detection',
        'date_notification',
        'date_traitement',
        'date_cloture',
        'action_corrective',
        'commentaire',
        'niveau_escalade',
        'metadata',
    ];

    protected function casts(): array
    {
        return [
            'detection_automatique' => 'boolean',
            'date_detection' => 'datetime',
            'date_notification' => 'datetime',
            'date_traitement' => 'datetime',
            'date_cloture' => 'datetime',
            'niveau_escalade' => 'integer',
            'metadata' => 'array',
        ];
    }

    /**
     * Rattachement polymorphique
     */
    public function rattachable(): MorphTo
    {
        return $this->morphTo();
    }

    /**
     * Auteur de l'alerte (si créée manuellement)
     */
    public function auteur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'auteur_id');
    }

    /**
     * Responsable du traitement de l'alerte
     */
    public function responsableTraitement(): BelongsTo
    {
        return $this->belongsTo(User::class, 'responsable_traitement_id');
    }

    /**
     * Vérifie si l'alerte est critique
     */
    public function isCritique(): bool
    {
        return $this->niveau_criticite === 'critique';
    }

    /**
     * Vérifie si l'alerte est non traitée
     */
    public function isNonTraitee(): bool
    {
        return in_array($this->statut, ['detectee', 'notifiee', 'analyse']);
    }
}
