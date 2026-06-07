<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'rol',
        'telefono',
        'direccion',
        'foto',
        'activo',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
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
            'activo' => 'boolean',
        ];
    }

    public function isAdmin(): bool
    {
        return $this->rol === 'admin';
    }

    public function isEmpleado(): bool
    {
        return $this->rol === 'empleado';
    }

    public function isCliente(): bool
    {
        return $this->rol === 'cliente';
    }

    public function adopciones()
    {
        return $this->hasMany(Adopcion::class);
    }

    public function donaciones()
    {
        return $this->hasMany(Donacion::class);
    }

    public function eventos()
    {
        return $this->belongsToMany(Evento::class, 'evento_usuario');
    }

    public function notificaciones()
    {
        return $this->hasMany(Notificacion::class);
    }
}
