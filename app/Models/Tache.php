<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Tache extends Model
{
    use SoftDeletes;
    use HasFactory;

    protected $table = 'taches';

    protected $fillable = [
        'code',
        'activite_id',
        'tache_parent_id',
        'intitule',
        'description',
        'responsable_id',
        'direction_id',
        'date_debut_prevu',
        'date_fin_prevu',
        'date_debut_reel',
        'date_fin_reel',
        'duree_estimee_jours',
        'priorite',
        'statut',
        'avancement',
        'commentaire',
        'ordre',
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
            'avancement' => 'decimal:2',
            'ordre' => 'integer',
            'metadata' => 'array',
        ];
    }

    public function activite(): BelongsTo
    {
        return $this->belongsTo(Activite::class);
    }

    public function tacheParent(): BelongsTo
    {
        return $this->belongsTo(Tache::class, 'tache_parent_id');
    }

    public function sousTaches(): HasMany
    {
        return $this->hasMany(Tache::class, 'tache_parent_id');
    }

    public function responsable(): BelongsTo
    {
        return $this->belongsTo(User::class, 'responsable_id');
    }

    public function direction(): BelongsTo
    {
        return $this->belongsTo(Structure::class, 'direction_id');
    }

    public function documents(): MorphMany
    {
        return $this->morphMany(Document::class, 'rattachable');
    }

    public function preuves(): MorphMany
    {
        return $this->morphMany(Preuve::class, 'rattachable');
    }

    public function alertes(): MorphMany
    {
        return $this->morphMany(Alerte::class, 'rattachable');
    }
}
