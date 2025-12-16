<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Arrangement extends Model
{
    use HasFactory;
    protected $primaryKey = 'arrangement_id';

    protected $fillable = [
        'name',
        'description',
        'audio_file',
        'partition_id',
        'user_id',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

    public function partition()
    {
        return $this->belongsTo(Partition::class, 'partition_id', 'partition_id');
    }
    public function tracks() {
        return $this->belongsToMany(
            Track::class,
            'arrangement_track',
            'arrangement_id',
            'track_id',
            'user_id',
        );
    }
    public function votes()
    {
        return $this->belongsToMany(
            Vote::class,
            'arrangement_vote',
            'arrangement_id',
            'vote_id'
        );
    }
    public function comments()
    {
        return $this->hasMany(Comment::class, 'arrangement_id', 'arrangement_id');
    }
    public function likes()
    {
        return $this->hasMany(Vote::class, 'arrangement_id', 'arrangement_id')
            ->where('is_dislike', false);
    }

    public function dislikes()
    {
        return $this->hasMany(Vote::class, 'arrangement_id', 'arrangement_id')
            ->where('is_dislike', true);
    }
}
