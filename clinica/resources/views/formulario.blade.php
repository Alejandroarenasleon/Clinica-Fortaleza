@extends('layout')

@section('content')
    <div class="container mt-5">
        <h2>Registro de Cliente</h2>
        <form action="{{ route('guardar.cliente') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="nombre" class="form-label">Nombre del Cliente:</label>
                <input type="text" name="nombre" id="nombre" class="form-control" required>
            </div>
            <div class="mb-3">
                <label for="telefono" class="form-label">Número de Teléfono:</label>
                <input type="text" name="telefono" id="telefono" class="form-control" required>
            </div>
            <div class="mb-3">
                <label for="edad" class="form-label">Edad:</label>
                <input type="number" name="edad" id="edad" class="form-control" required>
            </div>
            <div class="mb-3">
                <label for="atendido" class="form-label">¿Ya fue atendido por la clínica La Familia?</label>
                <select name="atendido" id="atendido" class="form-select" required>
                    <option value="Si">Sí</option>
                    <option value="No">No</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Guardar Cliente</button>
        </form>
    </div>
@endsection