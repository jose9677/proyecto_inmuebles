<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

// Modelo Rol: catálogo de roles del sistema (PK bigserial).
class Rol extends Model
{
    protected $fillable = [
        'description',
        'active'
    ];

    protected $casts = [
        'active' => 'boolean',
    ];

    protected $table = 'roles';
    protected $primaryKey = 'rol_id';
    // PK bigserial: Eloquent debe sincronizar el ID generado por la BD.
    public $incrementing = true;

    // Registros pivote rol-acción (tabla roles_actions).
    public function rolActions(): HasMany
    {
        return $this->hasMany(RolAction::class, 'rol_id', 'rol_id');
    }

    // Acciones permitidas al rol mediante el pivote (incluye timestamps).
    public function actions(): BelongsToMany
    {
        return $this->belongsToMany(Action::class, 'roles_actions', 'rol_id', 'action_id')
                    ->withTimestamps();
    }

    // Usuarios que tienen asignado este rol.
    public function users(): HasMany
    {
        return $this->hasMany(User::class, 'rol_id', 'rol_id');
    }
}
