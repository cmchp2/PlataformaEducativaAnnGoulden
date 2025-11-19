<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany; // <-- ¡IMPORTANTE AÑADIR ESTO!

class Topic extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'description',
        'grade_level',
    ];

    // --- ¡FUNCIÓN AÑADIDA! ---
    /**
     * Define la relación: Un Tema (Topic) tiene muchas Preguntas (Questions).
     */
    public function questions(): HasMany
    {
        return $this->hasMany(Question::class);
    }
    // --- FIN ---
}