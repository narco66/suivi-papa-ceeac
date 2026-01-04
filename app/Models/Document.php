<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Document extends Model
{
    use SoftDeletes;
    use HasFactory;

    protected $fillable = [
        'titre',
        'description',
        'fichier_nom',
        'fichier_chemin',
        'fichier_type_mime',
        'fichier_taille',
        'extension',
        'rattachable_type',
        'rattachable_id',
        'type',
        'categorie',
        'version',
        'statut',
        'niveau_confidentialite',
        'auteur_id',
        'date_archivage',
        'metadata',
    ];

    protected function casts(): array
    {
        return [
            'fichier_taille' => 'integer',
            'date_archivage' => 'datetime',
            'metadata' => 'array',
        ];
    }

    /**
     * Rattachement polymorphique (peut être lié à n'importe quel objet)
     */
    public function rattachable(): MorphTo
    {
        return $this->morphTo();
    }

    /**
     * Auteur du document
     */
    public function auteur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'auteur_id');
    }

    /**
     * Récupère la taille formatée du fichier
     */
    public function getTailleFormateeAttribute(): string
    {
        $bytes = $this->fichier_taille;
        if ($bytes >= 1073741824) {
            return number_format($bytes / 1073741824, 2) . ' GB';
        } elseif ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 2) . ' MB';
        } elseif ($bytes >= 1024) {
            return number_format($bytes / 1024, 2) . ' KB';
        } else {
            return $bytes . ' bytes';
        }
    }
}
