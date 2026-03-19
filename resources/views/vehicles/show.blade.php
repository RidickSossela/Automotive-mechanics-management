@extends('layouts.app')
@section('title', 'Veículo')
@section('content')
    <x-header icon="bi-car-front-fill" title="Veículo #{{ $vehicle->id }}" subtitle="Detalhes">
        <a class="btn btn-light btn-icon border" href="{{ route('vehicles.index') }}" title="Voltar"><i class="bi bi-arrow-left"></i></a>
        <a class="btn btn-light btn-icon border" href="{{ route('vehicles.edit', $vehicle) }}" title="Editar"><i class="bi bi-pencil-fill"></i></a>
    </x-header>

    <div class="card card-small">
        <div class="card-body">
            <p><strong>Placa:</strong> {{ $vehicle->plate }}</p>
            <p><strong>Marca:</strong> {{ $vehicle->brand }}</p>
            <p><strong>Modelo:</strong> {{ $vehicle->model }}</p>
            <p><strong>Proprietário:</strong> {{ $vehicle->customer->getDisplayName() }}</p>
        </div>
    </div>
@endsection