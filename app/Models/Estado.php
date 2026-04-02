<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Estado extends Model
{
    protected $table = 'estado';

    protected $primaryKey = 'id_estado';

    public $timestamps = false;

    protected $fillable = ['nombre'];

    /* relacion */
    public function personas(): hasMany
    {
        return $this->hasMany(Persona::class, 'id_estado', 'id_estado');
    }
}
