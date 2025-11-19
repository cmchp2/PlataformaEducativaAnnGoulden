<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany; // Importar HasMany

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * Definición de Roles
     */
    const ROLE_SUPERADMIN = 'superadmin';
    const ROLE_ADMIN = 'admin';
    const ROLE_DOCENTE = 'docente';
    const ROLE_ALUMNO = 'alumno';


    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'grade',    // <-- Añadido
        'section',  // <-- Añadido
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }


    // --- FUNCIONES DE ROL AÑADIDAS ---

    /**
     * Verifica si el usuario es Super Admin.
     */
    public function isSuperAdmin(): bool
    {
        return $this->role === self::ROLE_SUPERADMIN;
    }

    /**
     * Verifica si el usuario es Admin.
     */
    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    /**
     * Verifica si el usuario es Docente.
     */
    public function isDocente(): bool
    {
        return $this->role === self::ROLE_DOCENTE;
    }

    /**
     * Verifica si el usuario es Alumno.
     */
    public function isAlumno(): bool
    {
        return $this->role === self::ROLE_ALUMNO;
    }

    /**
     * Get the teacher assignments for the user.
     */
    public function assignments(): HasMany
    {
        return $this->hasMany(TeacherAssignment::class);
    }
}