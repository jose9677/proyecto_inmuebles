<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

#[Fillable([
    'user_id',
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
#[Hidden(['password', 'remember_token'])]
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
}
