@extends('layouts.app')
@section('title', 'Editar Veículo')
@section('content')
    <x-header icon="bi-car-front-fill" title="Editar Veículo: {{ $vehicle->model }}" subtitle="Atualizar dados do veículo">
        <a class="btn btn-light btn-icon border" href="{{ route('vehicles.index') }}" title="Voltar"><i class="bi bi-arrow-left"></i></a>
    </x-header>
    <form method="POST" action="{{ route('vehicles.update', $vehicle) }}" class="card card-small p-3">
        @csrf
        @method('PUT')
        <div class="row g-3">
            <div class="col-md-6"  value="{{ $vehicle->customer }}">
                <x-autocomplete 
                    url="{{ route('search.customers') }}" 
                    data-key="name"
                    placeholder="Buscar proprietário"
                    label="Proprietario:"
                    name="owner_id"
                    value="{{ $vehicle->customer->id }}"
                    displayValue="{{ $vehicle->customer->getDisplayName() }}"
                />
            </div>
            <div class="col-md-6"><label class="form-label">Placa</label><input name="plate" value="{{ $vehicle->plate }}" class="form-control" required></div>
            <div class="col-md-4"><label class="form-label">Marca</label><input name="brand" value="{{ $vehicle->brand }}" class="form-control" required></div>
            <div class="col-md-4"><label class="form-label">Modelo</label><input name="model" value="{{ $vehicle->model }}" class="form-control" required></div>
            <div class="col-md-4"><label class="form-label">Ano</label><input name="year" type="number" value="{{ $vehicle->year }}" class="form-control" required></div>
            <div class="col-md-6"><label class="form-label">Cor</label><input name="color" value="{{ $vehicle->color }}" class="form-control" required></div>
        </div>

        <div class="mt-4">
            <button class="btn btn-primary"><i class="bi bi-save"></i> Salvar</button>
            <a class="btn btn-secondary" href="{{ route('vehicles.index') }}">Cancelar</a>
        </div>
    </form>
@endsection