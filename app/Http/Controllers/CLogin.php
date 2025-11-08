<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MUsuario;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

class CLogin extends Controller
{
    public function index()
    {
        return view('VLogin.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'usuLogin' => 'required',
            'usuClave' => 'required',
        ]);

        $usuario = MUsuario::where('usuLogin', $request->usuLogin)->first();

        //echo $usuario;
        //exit;

        if ($usuario && Hash::check($request->usuClave, $usuario->usuClave)) {
            Session::put('usuario', $usuario);
            return redirect()->route('home');
        }

        return back()->withErrors(['login_error' => 'Credenciales inválidas.']);
    }

    public function logout()
    {
        Session::forget('usuario');
        return redirect()->route('login');
    }
}
