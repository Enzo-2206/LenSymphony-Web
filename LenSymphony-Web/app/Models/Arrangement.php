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
        // On précise 'user_id' car tu n'utilises pas la convention standard 'id'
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
}
