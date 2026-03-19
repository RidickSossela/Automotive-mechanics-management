@extends('layouts.app')
@section('title', 'Ordem de Serviço')
@section('content')
    <x-header icon="bi-journal-check" title="Ordem {{ $order->code }}" subtitle="Detalhes">
        <a class="btn btn-light btn-icon border" href="{{ route('service-orders.index') }}" title="Voltar"><i class="bi bi-arrow-left"></i></a>
        <a class="btn btn-light btn-icon border" href="{{ route('service-orders.edit', $order) }}" title="Editar"><i class="bi bi-pencil-fill"></i></a>
    </x-header>

    <div class="card card-small">
        <div class="card-body">
            <p><strong>Cliente:</strong> {{ $order->customer->person->firstName ?? '' }} {{ $order->customer->person->lastName ?? '' }}</p>
            <p><strong>Veículo:</strong> {{ $order->vehicle->plate ?? '' }}</p>
            <p><strong>Status:</strong> {{ $order->status }}</p>
        </div>
    </div>
@endsection
