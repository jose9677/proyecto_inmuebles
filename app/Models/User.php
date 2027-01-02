<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Support\Str;

#[Fillable([
    'v_e',
    'ced',
    'p_a',
    's_a',
    'p_n',
    's_n',
    'email',
    'email_verified_at',
    'password',
    'active',
    'email_active',
    'otp',
    'api_token',
    'landline',
    'mobile_phone',
    'blocked',
    'remember_token',
    'created_at',
    'updated_at',
    'rol_id'
    ])]
#[Hidden(['password', 'remember_token', 'otp', 'api_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasApiTokens, HasFactory, Notifiable;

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

    // Rol asignado al usuario (FK rol_id -> roles.rol_id).
    public function rol(): BelongsTo
    {
        return $this->belongsTo(Rol::class, 'rol_id', 'rol_id');
    }

    // IDs de acciones permitidas: consulta directa al pivote (PK compuesta).
    public function getAllPermittedActionIds()
    {
        $rol_actions = RolAction::where('rol_id', $this->rol_id)
                                ->pluck('action_id')
                                ->toArray();

        return array_unique($rol_actions);
    }

    protected function generateOtp()
    {
        $lenght = 6;

        $characters = '0123456789';

        $charactersLenght = strlen($characters);

        $randomString = '';

        for ($i = 0; $i < $lenght; $i++) { 
            $randomString .= $characters[rand(0, $charactersLenght -1)];
        }

        return $randomString;
    }

    //metodo para asiganar valores por defecto a estos campos en el registro...
    protected static function booted(): void
    {
        // Se ejecuta antes de guardar (tanto en create como en update)
        static::saving(function (User $user) {
            // Normalizar a mayúsculas solo si el valor no es nulo.
            $user->p_a = $user->p_a ? Str::upper($user->p_a) : null;
            $user->s_a = $user->s_a ? Str::upper($user->s_a) : null;
            $user->p_n = $user->p_n ? Str::upper($user->p_n) : null;
            $user->s_n = $user->s_n ? Str::upper($user->s_n) : null;
        });

        // Se ejecuta únicamente la primera vez que se crea el registro
        static::creating(function (User $user) {
            $user->active ??= false;
            $user->email_active ??= false;
            $user->blocked ??= false;
            $user->otp ??= $user->generateOtp();
        });
    }

    protected $table = 'users';
    protected $primaryKey = 'user_id';
    public $incrementing = true;
}
