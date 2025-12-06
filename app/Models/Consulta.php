<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Consulta extends Model {
    protected $fillable = [
        'paciente',
        'medico',
        'data_consulta',
        'horario',
        'status',
    ];

    public function medico(): BelongsTo {
        return $this->belongsTo(Medico::class);
    }

    public function paciente(): BelongsTo {
        return $this->belongsTo(Paciente::class);
    }
}
