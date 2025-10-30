<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Topic extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'subject',
    ];

    public function questions(): HasMany
    {
        return $this->hasMany(Question::class);
    }

    public function topicProgress(): HasMany
    {
        return $this->hasMany(TopicProgress::class);
    }

    public function topicPerformance(): HasMany
    {
        return $this->hasMany(TopicPerformance::class);
    }

    public function sessionHistory(): HasMany
    {
        return $this->hasMany(SessionHistory::class);
    }
}