@extends('layouts.app')
@section('title', 'Novo Veículo')
@section('content')
    <x-header icon="bi-car-front-fill" title="Novo Veículo" subtitle="{{ $customer? 'Cadastrar um veículo para o cliente: '.$customer->getDisplayName() : 'Cadastrar um veículo para um cliente' }}">
        <a class="btn btn-light btn-icon border" href="{{ route('vehicles.index') }}" title="Voltar"><i class="bi bi-arrow-left"></i></a>
    </x-header>

    <form method="POST" action="{{ route('vehicles.store') }}" class="card card-small p-3">
        @csrf
        <div class="row g-3">
            <div class="col-md-6">
                <x-autocomplete 
                    url="{{ route('search.customers') }}" 
                    data-key="name"
                    placeholder="Buscar proprietário"
                    label="Proprietario:"
                    name="owner_id"
                    value="{{ $customer? $customer->id : '' }}"
                />
            </div>
            <div class="col-md-6"><label class="form-label">Placa</label><input name="plate" class="form-control" required></div>
            <div class="col-md-4"><label class="form-label">Marca</label><input name="brand" class="form-control" required></div>
            <div class="col-md-4"><label class="form-label">Modelo</label><input name="model" class="form-control" required></div>
            <div class="col-md-4"><label class="form-label">Ano</label><input name="year" type="number" class="form-control" required></div>
            <div class="col-md-6"><label class="form-label">Cor</label><input name="color" class="form-control" required></div>
        </div>

        <div class="mt-4">
            <button class="btn btn-primary"><i class="bi bi-save"></i> Salvar</button>
            <a class="btn btn-secondary" href="{{ route('vehicles.index') }}">Cancelar</a>
        </div>
    </form>
@endsection