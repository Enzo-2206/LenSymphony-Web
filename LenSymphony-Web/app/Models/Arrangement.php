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

    public function partition() { return $this->belongsTo(Partition::class); }
    public function user() { return $this->belongsTo(User::class); }
    public function tracks() { return $this->hasMany(Track::class); }
    public function comments() { return $this->hasMany(Comment::class); }
    public function votes() { return $this->hasMany(Vote::class); }
}
