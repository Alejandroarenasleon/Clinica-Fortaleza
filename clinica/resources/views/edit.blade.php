@extends('layout')

@section('content')
    <div class="container mt-5">
        <h2>Editar Cliente</h2>
        <form action="{{ route('clientes.update', $cliente->id) }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="nombre" class="form-label">Nombre:</label>
                <input type="text" name="nombre" id="nombre" class="form-control" value="{{ $cliente->nombre }}" required>
            </div>
            <div class="mb-3">
                <label for="telefono" class="form-label">Teléfono:</label>
                <input type="text" name="telefono" id="telefono" class="form-control" value="{{ $cliente->telefono }}" required>
            </div>
            <div class="mb-3">
                <label for="edad" class="form-label">Edad:</label>
                <input type="number" name="edad" id="edad" class="form-control" value="{{ $cliente->edad }}" required>
            </div>
            <div class="mb-3">
                <label for="atendido" class="form-label">Atendido:</label>
                <select name="atendido" id="atendido" class="form-select" required>
                    <option value="Si" {{ $cliente->atendido ? 'selected' : '' }}>Sí</option>
                    <option value="No" {{ !$cliente->atendido ? 'selected' : '' }}>No</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Actualizar</button>
        </form>
    </div>
@endsection