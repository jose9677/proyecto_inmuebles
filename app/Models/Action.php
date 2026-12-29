<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Action extends Model
{
     protected $fillable = [
        'action_id',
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
    public $incrementing = false;
}
