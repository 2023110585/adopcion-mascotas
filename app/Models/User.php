<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    public const ROL_ADMIN = 'admin';
    public const ROL_ADOPTANTE = 'adoptante';

    protected $fillable = ['name', 'email', 'password', 'role', 'telefono', 'direccion'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function solicitudes(): HasMany
    {
        return $this->hasMany(Solicitud::class);
    }

    public function isAdmin(): bool
    {
        return $this->role === self::ROL_ADMIN;
    }

    public function isAdoptante(): bool
    {
        return $this->role === self::ROL_ADOPTANTE;
    }

    /** Ruta del panel según el tipo de usuario. */
    public function rutaPanel(): string
    {
        return $this->isAdmin() ? route('admin.dashboard') : route('adoptante.dashboard');
    }
}
