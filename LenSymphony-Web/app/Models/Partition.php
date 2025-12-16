<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Partition extends Model
{
    use HasFactory;
    protected $table = 'partitions';
    protected $primaryKey = 'partition_id';
    protected $fillable = [
        'title',
        'composer',
        'description',
        'genre',
        'musicxml_file',
        'pdf_file',
        'user_id'
    ];

    public function user() { return $this->belongsTo(User::class, 'user_id'); }
    public function arrangements() { return $this->hasMany(Arrangement::class, 'partition_id', 'partition_id'); }
}
