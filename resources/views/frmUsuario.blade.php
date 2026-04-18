@extends('layout.interno')
@section('title', 'EducatIO - Agregar Usuario')
@section('workspace')
<div class="card">
  <div class="card-header">
    Agregar Usuario
  </div>
  <div class="card-body">
    <p class="card-text">
        <form action="{{ route('usuarios.store') }}" method="post">
        @csrf

            <label for="NombresU">Nombre(s)</label>
            <input type="text" name="NombresU" class="form-control" required>
            <label for="ApellidosU">Apellido(s)</label>
            <input type="text" name="ApellidosU" class="form-control" required>
            <label for="Correo">Correo Electrónico</label>
            <input type="email" name="Correo" class="form-control" required>
            <label for="Contraseña">Contraseña</label>
            <input type="password" name="Contraseña" class="form-control" required>
            <label for="IdRol_FK">Rol</label>
            <select name="IdRol_FK" class="form-control" required>
                <option value="">Selecciona un rol</option>
                <option value="1">Administrador</option>
                <option value="2">Estudiante</option>
                <option value="3">Docente</option>
            </select>
            <br/><br/>
            <a href="{{ route('usuarios.index') }}" class="btn btn-secondary">Regresar</a>
            <button class="btn btn-primary">Agregar</button>
        </form>
    </p>
  </div>
</div>
@endsection