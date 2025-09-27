@extends('layout')

@section('content')
    <div class="container mt-5 text-center">
        <h1>Bienvenido a la Clínica Fortaleza</h1>
        <p>Sistema de gestión integral para captación y manejo de clientes, citas y servicios.</p>
        <a href="{{ route('registro.form') }}" class="btn btn-success">Registrar Cliente</a>
        <a href="{{ route('resultados.nuevos') }}" class="btn btn-info">Ver Clientes Nuevos</a>
        <a href="{{ route('resultados.existentes') }}" class="btn btn-info">Ver Clientes Existentes</a>
        <a href="{{ route('appointments.index') }}" class="btn btn-primary">Gestionar Citas</a>
    </div>
@endsection