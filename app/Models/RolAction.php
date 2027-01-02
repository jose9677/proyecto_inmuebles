<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

// Modelo pivote roles_actions con PK compuesta (rol_id, action_id).
class RolAction extends Model
{
    protected $fillable = [
        'created_at',
        'updated_at',
        'rol_id',
        'action_id'
    ];

    protected $table = 'roles_actions';
    // Eloquent no soporta PK compuesta en $primaryKey: usar null y query builder para bajas/updates.
    protected $primaryKey = null;
    // Sin clave autoincremental; altas con create() y el resto con where(rol_id, action_id).
    public $incrementing = false;

    // Rol asociado al permiso.
    public function rol(): BelongsTo
    {
        return $this->belongsTo(Rol::class, 'rol_id', 'rol_id');
    }

    // Acción asociada al permiso.
    public function action(): BelongsTo
    {
        return $this->belongsTo(Action::class, 'action_id', 'action_id');
    }
}
