@extends('layouts.app')
@section('title', 'Service')
@section('content')
    <x-header icon="bi-gear-fill" title="Serviço {{ $service->code }}" subtitle="Detalhes">
        <a class="btn btn-light btn-icon border" href="{{ route('services.index') }}" title="Voltar"><i class="bi bi-arrow-left"></i></a>
        <a class="btn btn-light btn-icon border" href="{{ route('services.edit', $service) }}" title="Editar"><i class="bi bi-pencil-fill"></i></a>
    </x-header>

    <div class="card">
        <div class="card-body">
            <p><strong>Descriçao:</strong> {{ $service->description }}</p>
            <p><strong>Ordem:</strong> {{ $service->service_order_id }}</p>
        </div>
    </div>
@endsection
