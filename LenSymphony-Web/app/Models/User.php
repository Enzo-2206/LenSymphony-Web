<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'username',
        'email',
        'password',
        'avatar',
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

    // Relations
    public function partitions() { return $this->hasMany(Partition::class); }
    public function arrangements() { return $this->hasMany(Arrangement::class); }
    public function comments() { return $this->hasMany(Comment::class); }
    public function votes() { return $this->hasMany(Vote::class); }

<<<<<<< HEAD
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

    public function ownsPartition($partition): bool
    {
        return $this->id === $partition->user_id;
    }
=======
    /**
     * Check whether the user is an administrator.
     */
    public function isAdmin(): bool
    {
        return $this->role === 'administrator';
    }

    /**
     * Check whether the user is an arranger.
     */
    public function isArrangeur(): bool
    {
        return $this->role === 'arranger';
    }

>>>>>>> f7d9089a36f8d5633fa7dc16141c94d72ef7d897
}
