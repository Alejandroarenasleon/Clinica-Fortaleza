@extends('layout')

@section('content')
    <div class="container mt-5">
        <h2>Clientes Atendidos (Existentes)</h2>
        
        <form action="{{ route('resultados.existentes') }}" method="GET" class="mb-4">
            <div class="input-group">
                <input type="text" name="search" class="form-control" placeholder="Buscar por nombre o teléfono" value="{{ $search ?? '' }}">
                <button type="submit" class="btn btn-primary">Buscar</button>
            </div>
        </form>

        @if($existentes->count() > 0)
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>Teléfono</th>
                        <th>Edad</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($existentes as $cliente)
                        <tr>
                            <td>{{ $cliente->nombre }}</td>
                            <td>{{ $cliente->telefono }}</td>
                            <td>{{ $cliente->edad }}</td>
                            <td>
                                <a href="{{ route('clientes.edit', $cliente->id) }}" class="btn btn-sm btn-warning">Editar</a>
                                <form action="{{ route('clientes.destroy', $cliente->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('¿Seguro?')">Eliminar</button>
                                </form>
                                <a href="{{ route('appointments.create') }}?client_id={{ $cliente->id }}" class="btn btn-sm btn-success">Programar Cita</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <p>No hay clientes existentes.</p>
        @endif
    </div>
@endsection