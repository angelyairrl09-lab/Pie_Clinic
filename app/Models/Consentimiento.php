<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Consentimiento extends Model
{
    protected $table = 'pc_consentimientos';

    protected $primaryKey = 'id_consentimiento';

    protected $fillable = [
        'id_expediente',
        'id_paciente',
        'fecha_emision',
        'datos_paciente',
        'antecedentes',
        'procedimiento',
        'beneficios',
        'riesgos',
        'cuidados_posteriores',
        'autoriza_fotografias',
        'creado_por',
    ];

    protected function casts(): array
    {
        return [
            'fecha_emision' => 'date',
            'datos_paciente' => 'array',
            'antecedentes' => 'array',
            'autoriza_fotografias' => 'boolean',
        ];
    }

    public function expediente(): BelongsTo
    {
        return $this->belongsTo(
            Expediente::class,
            'id_expediente',
            'id_expediente'
        );
    }

    public function paciente(): BelongsTo
    {
        return $this->belongsTo(
            Paciente::class,
            'id_paciente',
            'id_paciente'
        );
    }

    public function usuarioRegistro(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'creado_por',
            'id'
        );
    }
}