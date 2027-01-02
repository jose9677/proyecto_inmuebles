<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

// Modelo Action: acción/ruta protegida por permisos (PK bigserial).
class Action extends Model
{
     protected $fillable = [
        'description',
        'active',
        'module_id',
        'route',
        'method',
        'created_at',
        'updated_at'
    ];

    protected $casts = [
        'active' => 'boolean',
    ];

    protected $table = 'actions';
    protected $primaryKey = 'action_id';
    // PK bigserial: Eloquent debe sincronizar el ID generado por la BD.
    public $incrementing = true;

    // Módulo al que pertenece la acción (FK module_id -> modules.module_id).
    public function module(): BelongsTo
    {
        return $this->belongsTo(Module::class, 'module_id', 'module_id');
    }

    // Roles que tienen permitida esta acción (pivote con PK compuesta).
    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Rol::class, 'roles_actions', 'action_id', 'rol_id')
                    ->withTimestamps();
    }
}
