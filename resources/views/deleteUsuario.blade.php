@extends('layout.interno')
@section('title', 'EducatIO - Eliminar Usuario')
@section('workspace')
<div class="card">
  <div class="card-header">
    Eliminar Usuario 
  </div>
  <div class="card-body">
    <p class="card-text">
        <div class="alert alert-danger" role="alert">
            ¿Estas seguro que quieres eliminar este registro?
            <hr>
            <table class="table table-sm table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre(s)</th>
                        <th>Apellido(s)</th>
                        <th>Correo Electrónico</th>
                        <th>Contraseña</th>
                        <th>Rol</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>{{ $usuario->IdUsuario_PK }}</td>
                        <td>{{ $usuario->NombresU }}</td>
                        <td>{{ $usuario->ApellidosU }}</td>
                        <td>{{ $usuario->Correo }}</td>
                        <td>{{ $usuario->Contraseña }}</td>
                        <td>{{ $usuario->IdRol_FK }}</td>
                    </tr>
                    
                </tbody>
            </table>
            <hr>
            <form action='{{ url("usuarios/destroy/{$usuario->IdUsuario_PK}") }}' method="post">
            @csrf
            @method('delete')
                <a href="{{ route('usuarios.index') }}" class="btn btn-secondary">Regresar</a>
                <button class="btn btn-danger">Eliminar</button>
            </form>
        </div>
    </p>
  </div>
</div>

@endsection