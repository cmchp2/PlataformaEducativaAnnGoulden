<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ExerciseParameter extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'type',
        'options',
        'default_value',
        'topic_id',
    ];

    public function topic()
    {
        return $this->belongsTo(Topic::class);
    }
}
