<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Personaloficina extends Model
{
    protected $table = 'personal_oficina';
    protected $primaryKey = 'id_personal';
    public $timestamps = false;

    protected $fillable = [
        'id_persona',
        'id_cargo',
        'id_usuario'
    ];

    public function cargo(): BelongsTo
    {
        return $this->belongsTo(Cargo::class, 'id_cargo','id_cargo');
    }
    public function usuario(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'id_usuario','id_usuario');
    }
    public function persona(): BelongsTo
    {
        return $this->belongsTo(Persona::class, 'id_persona','id_persona');
    }
}
