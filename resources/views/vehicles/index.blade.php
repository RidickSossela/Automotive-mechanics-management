@extends('layouts.app')
@section('title', 'Veículos')
@section('content')
    <x-header icon="bi-car-front-fill" title="Veículos" subtitle="Veículos Registrados">
        <a class="btn btn-primary" href="{{ route('vehicles.create') }}"><i class="bi bi-plus-lg"></i> Novo Veículo</a>
    </x-header>

    <div class="card">
        <div class="card-body">
            <form method="GET" class="row g-2 mb-3">
                <div class="col-md-4"><input name="plate" value="{{ request('plate') }}" class="form-control" placeholder="Placa"></div>
                <div class="col-md-2"><button class="btn btn-outline-secondary">Filtrar</button></div>
            </form>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                    <tr>
                        <th>Placa</th>
                        <th>Proprietário</th>
                        <th>Marca</th>
                        <th>Modelo</th>
                        <th>Cor</th>
                        <th></th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($vehicles as $vehicle)
                        <tr>
                            <td>{{ $vehicle->plate }}</td>
                            <td>{{ $vehicle->customer->getDisplayName()  }}</td>
                            <td>{{ $vehicle->brand }}</td>
                            <td>{{ $vehicle->model }}</td>
                            <td>{{ $vehicle->color }}</td>
                            <td class="text-end">
                                <x-actions :show-url="route('vehicles.show', $vehicle)" :edit-url="route('vehicles.edit', $vehicle)" :delete-url="route('vehicles.destroy', $vehicle)" />
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-3">{{ $vehicles->links() }}</div>
        </div>
    </div>
@endsection
