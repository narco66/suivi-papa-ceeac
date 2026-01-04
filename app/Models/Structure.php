<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Structure extends Model
{
    use SoftDeletes;
    use HasFactory;

    protected $fillable = [
        'code',
        'nom',
        'description',
        'type',
        'niveau_institutionnel',
        'structure_parent_id',
        'actif',
        'ordre',
        'metadata',
    ];

    protected function casts(): array
    {
        return [
            'actif' => 'boolean',
            'ordre' => 'integer',
            'metadata' => 'array',
        ];
    }

    /**
     * Structure parente
     */
    public function structureParent(): BelongsTo
    {
        return $this->belongsTo(Structure::class, 'structure_parent_id');
    }

    /**
     * Structures enfants
     */
    public function structuresEnfants(): HasMany
    {
        return $this->hasMany(Structure::class, 'structure_parent_id');
    }

    /**
     * Utilisateurs de cette structure
     */
    public function utilisateurs(): HasMany
    {
        return $this->hasMany(User::class);
    }
}
