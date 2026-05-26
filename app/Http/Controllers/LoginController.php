<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Usuario;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    public function index()
    {
        return view('login');
    }

    public function login(Request $request)
    {
        $usuario = Usuario::where('usuario', $request->usuario)->first();

        if ($usuario && Hash::check($request->password, $usuario->password)) {
            session([
                'usuario_id' => $usuario->id,
                'nombre_completo' => $usuario->nombre_completo,
                'usuario' => $usuario->usuario,
                'rol' => $usuario->rol
            ]);

            if ($usuario->rol == 'admin') {
                return redirect('/admin/usuarios');
            }

            return redirect('/perfil');
        }

        return back()->with('error', 'Usuario o contraseña incorrectos');
    }

    public function logout()
    {
        session()->flush();
        return redirect('/');
    }

    public function perfil()
    {
        if (!session()->has('usuario_id')) {
            return redirect('/');
        }

        return view('perfil');
    }
}