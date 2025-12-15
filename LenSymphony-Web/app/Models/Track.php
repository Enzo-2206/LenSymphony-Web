<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Track extends Model
{
    protected $table = 'tracks';
    protected $fillable = ['track_name', 'arrangement_id', 'instrument_id'];

    public function arrangement() { return $this->belongsTo(Arrangement::class); }
    public function instrument() { return $this->belongsTo(Instrument::class); }
}
