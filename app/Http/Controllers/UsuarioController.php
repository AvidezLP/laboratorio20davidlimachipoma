<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Usuario;
use Illuminate\Support\Facades\Hash;

class UsuarioController extends Controller
{
    public function index()
    {
        if (session('rol') != 'admin') {
            return redirect('/');
        }

        $usuarios = Usuario::all();
        return view('usuarios.index', compact('usuarios'));
    }

    public function create()
    {
        if (session('rol') != 'admin') {
            return redirect('/');
        }

        return view('usuarios.create');
    }

    public function store(Request $request)
    {
        if (session('rol') != 'admin') {
            return redirect('/');
        }

        Usuario::create([
            'nombre_completo' => $request->nombre_completo,
            'usuario' => $request->usuario,
            'password' => Hash::make($request->password),
            'rol' => $request->rol
        ]);

        return redirect('/admin/usuarios');
    }

    public function edit($id)
    {
        if (session('rol') != 'admin') {
            return redirect('/');
        }

        $usuario = Usuario::findOrFail($id);
        return view('usuarios.edit', compact('usuario'));
    }

    public function update(Request $request, $id)
    {
        if (session('rol') != 'admin') {
            return redirect('/');
        }

        $usuario = Usuario::findOrFail($id);

        $usuario->nombre_completo = $request->nombre_completo;
        $usuario->usuario = $request->usuario;
        $usuario->rol = $request->rol;

        if ($request->password) {
            $usuario->password = Hash::make($request->password);
        }

        $usuario->save();

        return redirect('/admin/usuarios');
    }

    public function destroy($id)
    {
        if (session('rol') != 'admin') {
            return redirect('/');
        }

        Usuario::destroy($id);

        return redirect('/admin/usuarios');
    }
}