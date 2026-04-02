<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Rol extends Model
{

    protected $table = 'rol';

    protected $primaryKey = 'id_rol';

    protected $fillable = ['nombre'];

    public $timestamps = false;
// Relación inversa opcional
    public function usuarios(): HasMany
    {
        return $this->hasMany(Usuario::class, 'id_rol', 'id_rol');
    }
}
