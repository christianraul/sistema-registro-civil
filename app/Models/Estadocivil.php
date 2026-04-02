<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Estadocivil extends Model
{
    protected $table = 'estadocivil';

    protected $primaryKey = 'id_estado_civil';

    public $timestamps = false;

    protected $fillable = [
        'nombre'
    ];

    /* RELACION */
    public function personas(): hasMany
    {
        return $this->hasMany(Persona::class, 'id_estado_civil', 'id_estado_civil');
    }
}
