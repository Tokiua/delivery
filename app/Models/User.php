<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
// Borra la línea de Cashier/Billable aquí

class User extends Authenticatable
{
    use HasFactory, Notifiable; // Borra ", Billable" de aquí

    protected $fillable = [
        'name',
        'email',
        'password',
        'google_id',
        'is_premium',
        'avatar',
    ];

    // ... resto del código igual

    /**
     * Los atributos que deben ocultarse para la serialización.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Los atributos que deben castearse (convertirse a un tipo de dato).
     *
     * @var array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_premium' => 'boolean', // Convierte el 0/1 de la DB a true/false
        ];
    }
}