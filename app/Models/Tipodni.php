<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Tipodni extends Model
{
    protected $table = 'tipodni';

    protected $primaryKey = 'id_tipodni';

    public $timestamps = false;

    protected $fillable = ['tipo_dni'];

    /* Relacion */
    public function personas(): hasMany
    {
        return $this->hasMany(Persona::class, 'id_tipodni', 'id_tipodni');
    }
}
