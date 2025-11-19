<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Question extends Model
{
    use HasFactory;

    /**
     * Los atributos que se pueden asignar en masa.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'topic_id',
        'question_text',
        'image_path',
        'option_1',
        'option_2',
        'option_3',
        'option_4',
        'option_5',
        'correct_option',
        'difficulty_level',
        'explanation',
    ];

    /**
     * Define la relación: una Pregunta (Question) pertenece a un Tema (Topic).
     */
    public function topic(): BelongsTo
    {
        return $this->belongsTo(Topic::class);
    }
}