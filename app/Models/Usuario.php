<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;


class Usuario extends Authenticatable
{
    protected $table = 'usuario';
    protected $primaryKey = 'id_usuario';
    public $timestamps = false;

    protected $fillable = ['email', 'password', 'id_rol'];
    protected $hidden = ['password'];

    public function rol(): BelongsTo
    {
        // El segundo parámetro es la columna en Usuario,
        // el tercero la PK en Rol
        return $this->belongsTo(Rol::class, 'id_rol', 'id_rol');
    }
}
