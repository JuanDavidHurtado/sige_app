<?php

namespace App\Http\Controllers;

use App\Models\MDocente;
use Illuminate\Support\Facades\Session;

class CDocente extends Controller
{
    public function index()
    {
        $docentes = MDocente::limit(50)->get();
        return view('VDocente.lista', compact('docentes'));
    }
}
