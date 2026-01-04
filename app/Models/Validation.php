<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Validation extends Model
{
    use SoftDeletes;
    use HasFactory;

    protected $fillable = [
        'validable_type',
        'validable_id',
        'validateur_id',
        'niveau_validation',
        'decision',
        'commentaire',
        'ordre',
        'requis',
        'metadata',
    ];

    protected function casts(): array
    {
        return [
            'ordre' => 'integer',
            'requis' => 'boolean',
            'metadata' => 'array',
        ];
    }

    /**
     * Rattachement polymorphique (peut valider n'importe quel objet)
     */
    public function validable(): MorphTo
    {
        return $this->morphTo();
    }

    /**
     * Utilisateur qui effectue la validation
     */
    public function validateur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'validateur_id');
    }

    /**
     * Vérifie si la validation est acceptée
     */
    public function isValidee(): bool
    {
        return $this->decision === 'valide';
    }

    /**
     * Vérifie si la validation est rejetée
     */
    public function isRejetee(): bool
    {
        return $this->decision === 'rejete';
    }
}
