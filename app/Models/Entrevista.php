<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Entrevista extends Model
{
    protected $table = 'entrevistas';

    protected $fillable = ['solicitud_id', 'fecha', 'hora', 'tipo', 'observaciones'];

    protected function casts(): array
    {
        return ['fecha' => 'date'];
    }

    public function solicitud(): BelongsTo
    {
        return $this->belongsTo(Solicitud::class);
    }
}
