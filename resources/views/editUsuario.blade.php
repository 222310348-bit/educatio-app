@extends('layout.interno')
@section('title', 'EducatIO - Editar Usuario')
@section('workspace')
<div class="card">
  <div class="card-header">
    Editar Usuario
  </div>
  <div class="card-body">
    <p class="card-text">
        <form method="post">
        @csrf
        @method('put')

            <label for="NombresU">Nombre(s)</label>
            <input type="text" name="NombresU" class="form-control" value = "{{ $usuario->NombresU }}" required>
            <label for="ApellidosU">Apellido(s)</label>
            <input type="text" name="ApellidosU" class="form-control" value = "{{ $usuario->ApellidosU }}" required>
            <label for="Correo">Correo Electrónico</label>
            <input type="email" name="Correo" class="form-control" value = "{{ $usuario->Correo }}" required>
            <label for="Contraseña">Contraseña</label>
            <input type="password" name="Contraseña" class="form-control" value = "{{ $usuario->Contraseña }}" required>
            <label for="IdRol_FK">Rol</label>
            <select name="IdRol_FK" class="form-control" required>
                <option value="">Selecciona un rol</option>
                <option value="1" {{ $usuario->IdRol_FK == 1 ? 'selected' : '' }}>Administrador</option>
                <option value="2" {{ $usuario->IdRol_FK == 2 ? 'selected' : '' }}>Estudiante</option>
                <option value="3" {{ $usuario->IdRol_FK == 3 ? 'selected' : '' }}>Docente</option>
            </select>
            
            <br/><br/>
            <a href="{{ route('usuarios.index') }}" class="btn btn-secondary">Regresar</a>
            <button class="btn btn-primary">Editar</button>
        </form>
    </p>
  </div>
</div>


@endsection