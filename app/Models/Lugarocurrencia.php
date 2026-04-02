<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Lugarocurrencia extends Model
{
    protected $table = 'lugar_ocurrencia';

    protected $primaryKey = 'id_lugar';

    public $timestamps = false;

    protected $fillable = [
        'id_centro',
        'lugar'
    ];

    public function centro(): BelongsTo
    {
        return $this->belongsTo(Centro::class, 'id_centro', 'id_centro');
    }
}
