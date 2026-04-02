<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Lugargeografico extends Model
{
    protected $table = 'lugar_geografico';

    protected $primaryKey = 'id_lugar_geografico';

    public $timestamps = false;

    protected $fillable = [
        'region',
        'provincia',
        'distrito',
        'centro_poblado'
    ];

    /* relacion */
    public function personas(): hasMany
    {
        return $this->hasMany(Persona::class, 'id_lugar_geografico', 'id_lugar_geografico');
    }
}
