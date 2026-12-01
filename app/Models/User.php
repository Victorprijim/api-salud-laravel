<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;

#[Fillable(['name', 'email', 'password', 'rol', 'peso', 'altura', 'alergias'])]
#[Hidden(['password'])]
class User extends Authenticatable
{
    use HasFactory;

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'peso' => 'decimal:2',
            'altura' => 'decimal:2',
        ];
    }

    public function tokens(): HasMany
    {
        return $this->hasMany(Token::class);
    }

    public function historiales(): HasMany
    {
        return $this->hasMany(Historial::class, 'paciente_id');
    }

    public function historialesMedico(): HasMany
    {
        return $this->hasMany(Historial::class, 'medico_id');
    }

    public function esMedico(): bool
    {
        return $this->rol === 'medico';
    }

    public function esPaciente(): bool
    {
        return $this->rol === 'paciente';
    }
}
