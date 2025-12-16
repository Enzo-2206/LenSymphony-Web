<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vote extends Model
{
    use HasFactory;
    protected $fillable = ['is_like'];

    public function user() { return $this->belongsTo(User::class); }
    public function arrangement() { return $this->belongsTo(Arrangement::class); }
}
