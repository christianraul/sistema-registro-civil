<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Centro extends Model
{
    protected $table = 'centro';

    protected $primaryKey = 'id_centro';

    public $timestamps = false;

    protected $fillable = [
        'nombre',
        'id_lugar_geografico',
        'tipo'
    ];

    /* relacion */
    public function centro():HasMany
    {
        return $this->hasMany(Nacimiento::class, 'id_centro', 'id_centro');
    }
}
