<?php

namespace App\Http\Controllers;

use App\Models\Usuarios;
use App\Http\Controllers\Controller;
use Illuminate\Http\Response;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;


class UsuariosController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): Response
    {
        $datos = Usuarios::all();
        return response(view('inicioUsuarios', compact('datos')));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return response(view('frmUsuario'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $usuario = new Usuarios();
        $usuario->NombresU = $request->input('NombresU');
        $usuario->ApellidosU = $request->input('ApellidosU');
        $usuario->Correo = $request->input('Correo');
        $usuario->Contraseña = $request->input('Contraseña', $request->input('contraseña'));
        $usuario->IdRol_FK = $request->input('IdRol_FK');
        
        $usuario->save();

        return redirect()->route('usuarios.index')->with("success", "Registro guardado");
    }

    /**
     * Display the specified resource.
     */
    public function show(int $IdUsuario_PK): Response
    {
        $usuario = Usuarios::find($IdUsuario_PK);
        return response(view('deleteUsuario', compact('usuario')));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(int $IdUsuario_PK): Response
    {
        $usuario = Usuarios::find($IdUsuario_PK);
        return response(view('editUsuario', compact('usuario')));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, int $IdUsuario_PK): RedirectResponse
    {
        $usuario = Usuarios::find($IdUsuario_PK);
        $usuario->NombresU = $request->input('NombresU');
        $usuario->ApellidosU = $request->input('ApellidosU');
        $usuario->Correo = $request->input('Correo');
        $usuario->Contraseña = $request->input('Contraseña', $request->input('contraseña'));
        $usuario->IdRol_FK = $request->input('IdRol_FK');

        $usuario->save();

        return redirect('/usuarios');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $IdUsuario_PK): RedirectResponse
    {
        $usuario = Usuarios::find($IdUsuario_PK);
        $usuario->delete();

        return redirect('/usuarios');
    }
}
