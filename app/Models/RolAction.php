<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RolAction extends Model
{
    protected $fillable = [
        'created_at',
        'updated_at',
        'rol_id',
        'action_id'
    ];

    protected $table = 'roles_actions';
    protected $primaryKey = ['rol_id', 'action_id'];
    public $incrementing = false;
}
