@extends('layout.interno')
@section('title', 'EducatIO - Usuarios')
@section('workspace')
    <div class="card">
        <h5 class="card-header">Gestión de Usuarios</h5>
        <div class="card-body">
            <div class="row">
                <div class="col-sm-12">
                    @if($mensaje = Session::get('success'))
                        <div class="alert alert-success" role="alert">
                            {{ $mensaje }}
                        </div>
                    @endif
                </div>
            </div>
            <h5 class="card-title">Lista de Usuarios</h5>
            <p>
                <a href="{{ route('usuarios.create') }}" class="btn btn-primary">Agregar Usuario</a>
            </p>

            <hr>
            <p class="card-text">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th scope="col">ID</th>
                            <th scope="col">Nombre(s)</th>
                            <th scope="col">Apellido(s)</th>
                            <th scope="col">Correo Electrónico</th>
                            <th scope="col">Contraseña</th>
                            <th scope="col">Rol</th>

                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($datos as $usuario)
                        
                        <tr>
                            <td>{{ $usuario->IdUsuario_PK }}</td>
                            <td>{{ $usuario->NombresU }}</td>
                            <td>{{ $usuario->ApellidosU }}</td>
                            <td>{{ $usuario->Correo }}</td>
                            <td>{{ $usuario->Contraseña }}</td>
                            <td>{{ $usuario->IdRol_FK }}</td>
                            <td style="text-align: center; "><a href='{{ url("usuarios/edit/{$usuario->IdUsuario_PK}") }}'><i class="bi bi-pencil"></i></a></td>
                            <td style="text-align: center; "><a href='{{ url("usuarios/show/{$usuario->IdUsuario_PK}") }}'><i class="bi bi-trash"></i></a></td>
                        </tr>

                        @endforeach
                    </tbody>
                    </table>
                </table>
            </p>
        </div>
    </div>
@endsection
