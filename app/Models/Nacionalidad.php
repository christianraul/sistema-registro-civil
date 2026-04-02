<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Nacionalidad extends Model
{
    protected $table = 'nacionalidad';

    protected $primaryKey = 'id_nacionalidad';

    public $timestamps = false;

    protected $fillable = ['nombre'];

    /* relacion */
    public function personas(): hasMany
    {
        return $this->hasMany(Persona::class, 'id_nacionalidad', 'id_nacionalidad');
    }
}
