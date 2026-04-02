<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Cargo extends Model
{
    protected $table = 'cargo';
    protected $primaryKey = 'id_cargo';
    public $timestamps = false;

    protected $fillable = ['nombre'];

    public function cargo(): HasMany
    {
        return $this->HasMany(Cargo::class, 'id_cargo');
    }
}
