<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, HasRoles, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'fonction',
        'structure_id',
        'niveau_institutionnel',
        'superieur_hierarchique_id',
        'telephone',
        'whatsapp',
        'telephone_secondaire',
        'email_secondaire',
        'adresse_batiment',
        'adresse_ville',
        'adresse_pays',
        'localisation',
        'avatar',
        'signature_electronique',
        'langue_preferee',
        'fuseau_horaire',
        'preferences_notification',
        'notes_internes',
        'statut_compte',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'preferences_notification' => 'array',
        ];
    }

    /**
     * Structure à laquelle l'utilisateur est rattaché
     */
    public function structure(): BelongsTo
    {
        return $this->belongsTo(Structure::class);
    }

    /**
     * Supérieur hiérarchique
     */
    public function superieurHierarchique(): BelongsTo
    {
        return $this->belongsTo(User::class, 'superieur_hierarchique_id');
    }

    /**
     * Subordonnés directs
     */
    public function subordonnes(): HasMany
    {
        return $this->hasMany(User::class, 'superieur_hierarchique_id');
    }
}
