<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Hash;

class MUsuario extends Model
{
    protected $table = 'usuarios';
    protected $primaryKey = 'idusuario';
    public $timestamps = false;

    protected $fillable = [
        'usuNombre',
        'usuApellido',
        'usuLogin',
        'usuClave',
    ];

    // Validar credenciales
    public static function autenticar($login, $clave)
    {
        $usuario = self::where('usuLogin', $login)->first();
        if ($usuario && Hash::check($clave, $usuario->usuClave)) {
            return $usuario;
        }
        return null;
    }
}
