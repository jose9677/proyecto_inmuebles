<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

// Modelo Module: agrupación de acciones del sistema (PK bigserial).
class Module extends Model
{
    protected $fillable = [
        'description',
        'active',
        'created_at',
        'updated_at'
    ];

    protected $casts = [
        'active' => 'boolean',
    ];

    protected $table = 'modules';
    protected $primaryKey = 'module_id';
    // PK bigserial: Eloquent debe sincronizar el ID generado por la BD.
    public $incrementing = true;

    // Acciones que pertenecen a este módulo.
    public function actions(): HasMany
    {
        return $this->hasMany(Action::class, 'module_id', 'module_id');
    }
}
