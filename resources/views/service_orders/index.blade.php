@extends('layouts.app')
@section('title', 'Ordens de Serviço')
@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1>Ordens de Serviço</h1>
        <a class="btn btn-primary" href="{{ route('service-orders.create') }}">Nova Ordem</a>
    </div>

    <form method="GET" class="row g-2 mb-3">
        <div class="col-auto"><input name="code" value="{{ request('code') }}" class="form-control" placeholder="Código"></div>
        <div class="col-auto"><input name="status" value="{{ request('status') }}" class="form-control" placeholder="Status"></div>
        <div class="col-auto"><button class="btn btn-outline-secondary">Filtrar</button></div>
    </form>

    <table class="table table-striped">
        <thead><tr><th>#</th><th>Código</th><th>Cliente</th><th>Veículo</th><th>Status</th><th></th></tr></thead>
        <tbody>
        @foreach($orders as $o)
            <tr>
                <td>{{ $o->id }}</td>
                <td>{{ $o->code }}</td>
                <td>{{ $o->customer->person->firstName ?? '' }} {{ $o->customer->person->lastName ?? '' }}</td>
                <td>{{ $o->vehicle->plate ?? '' }}</td>
                <td>{{ $o->status }}</td>
                <td>
                    <x-actions :show-url="route('service-orders.show', $o)" :edit-url="route('service-orders.edit', $o)" :delete-url="route('service-orders.destroy', $o)" />
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>

    {{ $orders->links() }}
@endsection
