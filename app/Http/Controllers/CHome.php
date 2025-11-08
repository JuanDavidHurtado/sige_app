<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class CHome extends Controller
{
    public function index()
    {
        $usuario = Session::get('usuario');
        return view('VHome.home', compact('usuario'));
    }
}
