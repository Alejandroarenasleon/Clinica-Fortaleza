@extends('layout')

@section('content')
    <div class="container mt-5">
        <h2>Editar Doctor</h2>
        <form action="{{ route('doctors.update', $doctor->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label for="name" class="form-label">Nombre:</label>
                <input type="text" name="name" id="name" class="form-control" value="{{ $doctor->name }}" required>
            </div>
            <div class="mb-3">
                <label for="specialty" class="form-label">Especialidad:</label>
                <input type="text" name="specialty" id="specialty" class="form-control" value="{{ $doctor->specialty }}" required>
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Email:</label>
                <input type="email" name="email" id="email" class="form-control" value="{{ $doctor->email }}" required>
            </div>
            <button type="submit" class="btn btn-primary">Actualizar</button>
        </form>
    </div>
@endsection