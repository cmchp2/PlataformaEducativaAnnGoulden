<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TopicPerformance extends Model
{
    use HasFactory;

    protected $table = 'topic_performance';

    protected $fillable = [
        'user_id',
        'topic_id',
        'current_difficulty',
        'consecutive_correct_answers',
        'consecutive_incorrect_answers',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function topic(): BelongsTo
    {
        return $this->belongsTo(Topic::class);
    }
}