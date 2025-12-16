<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * Les attributs qui peuvent être assignés en masse.
     * Important : J'ai ajouté name/firstname pour votre formulaire d'inscription.
     */
    protected $fillable = [
        'username',
        'email',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // --- RELATIONS ---
    public function partitions() { return $this->hasMany(Partition::class); }
    public function arrangements() { return $this->hasMany(Arrangement::class); }
    public function comments() { return $this->hasMany(Comment::class); }
    public function votes() { return $this->hasMany(Vote::class); }

    // --- GESTION DES RÔLES (En Français selon votre tableau) ---

    public function isUser(): bool
    {
        return $this->role === 'utilisateur';
    }

    public function isArrangeur(): bool
    {
        return $this->role === 'arrangeur';
    }

    public function isAdmin(): bool
    {
        return $this->role === 'administrateur';
    }

    /**
     * Vérifie si l'utilisateur est propriétaire d'une ressource (ex: partition)
     */
    public function ownsPartition($partition): bool
    {
        return $this->id === $partition->user_id;
    }
}
