<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
    protected $primaryKey = 'comment_id';
    /** @use HasFactory<\Database\Factories\CommentFactory> */
    use HasFactory;
    protected $fillable = [
        'title',
        'content',
        'rating',
        'user_id',
        'arrangement_id',
    ];
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function arrangement()
    {
        return $this->belongsTo(Arrangement::class);
    }
}
