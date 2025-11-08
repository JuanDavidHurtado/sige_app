@extends('VLayout.master')

@section('title', 'Inicio')

@section('content')
    <div class="card shadow-sm p-4">
        <h2 class="mb-3">Bienvenido, {{ $usuario->usuNombre }} {{ $usuario->usuApellido }}</h2>
        <p>Este es tu panel principal.</p>
    </div>
@endsection
