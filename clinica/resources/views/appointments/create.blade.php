@extends('layout')

@section('content')
    <div class="container mt-5">
        <h2>Programar Cita</h2>
        <form action="{{ route('appointments.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="client_id" class="form-label">Cliente:</label>
                <select name="client_id" id="client_id" class="form-select" required>
                    @foreach($clients as $client)
                        <option value="{{ $client->id }}" {{ request('client_id') == $client->id ? 'selected' : '' }}>{{ $client->nombre }}</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <label for="doctor_id" class="form-label">Doctor:</label>
                <select name="doctor_id" id="doctor_id" class="form-select" required>
                    @foreach($doctors as $doctor)
                        <option value="{{ $doctor->id }}">{{ $doctor->name }} ({{ $doctor->specialty }})</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <label for="service_id" class="form-label">Servicio:</label>
                <select name="service_id" id="service_id" class="form-select" required>
                    @foreach($services as $service)
                        <option value="{{ $service->id }}">{{ $service->name }} (${{ $service->price }})</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <label for="date" class="form-label">Fecha:</label>
                <input type="date" name="date" id="date" class="form-control" required>
            </div>
            <div class="mb-3">
                <label for="time" class="form-label">Hora:</label>
                <input type="time" name="time" id="time" class="form-control" required>
            </div>
            <div class="mb-3">
                <label for="notes" class="form-label">Notas:</label>
                <textarea name="notes" id="notes" class="form-control"></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Programar</button>
        </form>
    </div>
@endsection