@extends('layout')

@section('content')
    <div class="container mt-5">
        <h2>Editar Cita</h2>
        <form action="{{ route('appointments.update', $appointment->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label for="client_id" class="form-label">Cliente:</label>
                <select name="client_id" id="client_id" class="form-select" required>
                    @foreach($clients as $client)
                        <option value="{{ $client->id }}" {{ $appointment->client_id == $client->id ? 'selected' : '' }}>{{ $client->nombre }}</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <label for="doctor_id" class="form-label">Doctor:</label>
                <select name="doctor_id" id="doctor_id" class="form-select" required>
                    @foreach($doctors as $doctor)
                        <option value="{{ $doctor->id }}" {{ $appointment->doctor_id == $doctor->id ? 'selected' : '' }}>{{ $doctor->name }} ({{ $doctor->specialty }})</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <label for="service_id" class="form-label">Servicio:</label>
                <select name="service_id" id="service_id" class="form-select" required>
                    @foreach($services as $service)
                        <option value="{{ $service->id }}" {{ $appointment->service_id == $service->id ? 'selected' : '' }}>{{ $service->name }} (${{ $service->price }})</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <label for="date" class="form-label">Fecha:</label>
                <input type="date" name="date" id="date" class="form-control" value="{{ $appointment->date }}" required>
            </div>
            <div class="mb-3">
                <label for="time" class="form-label">Hora:</label>
                <input type="time" name="time" id="time" class="form-control" value="{{ $appointment->time }}" required>
            </div>
            <div class="mb-3">
                <label for="notes" class="form-label">Notas:</label>
                <textarea name="notes" id="notes" class="form-control">{{ $appointment->notes }}</textarea>
            </div>
            <button type="submit" class="btn btn-primary">Actualizar</button>
        </form>
    </div>
@endsection