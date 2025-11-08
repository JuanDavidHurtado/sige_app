<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MDocente extends Model
{
    protected $table = 'idoneidad_docente';
    protected $primaryKey = 'id';
    public $timestamps = false;

    protected $fillable = [
        'DOC_RUN',
        'DOC_DV',
        'DOC_NOMBRE',
        'DOC_PATERNO',
        'DOC_MATERNO',
        'DOC_GENERO',
        'DOC_FEC_NAC',
        'RBD',
        'NOMBRE_ESTA',
        'FUNCION_PRINCIPAL',
        'FUNCION_SECUNDARIA',
        'HORAS_CONTRATO',
        'HORAS_INGLES',
        'HORAS_DIRECTIVAS',
        'HORAS_TECNICO_PEDAGOGICA',
        'HORAS_AULA',
        'HORAS_PEDAGOGICAS_FUNCION_1',
        'HORAS_PEDAGOGICAS_FUNCION_2',
        'SECTOR_FUNCION_1',
        'SUB_SECTOR_FUNCION_1',
        'SECTOR_FUNCION_2',
        'SUB_SECTOR_FUNCION_2',
        'ESTADO_IDONEIDAD',
    ];
}
