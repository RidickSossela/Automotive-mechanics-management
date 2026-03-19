@extends('layouts.app')

@section('title', 'Customer')

@section('content')
    <x-header icon="bi-people-fill" title="Cliente" subtitle="Detahles do cliente">
        <a class="btn btn-light btn-icon border" href="{{ route('customers.index') }}" title="Voltar"><i class="bi bi-arrow-left"></i></a>
        <a class="btn btn-light btn-icon border" href="{{ route('customers.edit', $customer) }}" title="Editar"><i class="bi bi-pencil-fill"></i></a>
    </x-header>

    <div class="card">
        <div class="card-body">
            <p><strong>Name:</strong> {{ $customer->getIcon().' '.$customer->getDisplayName() }}</p>
            <p><strong>CPF/CNPJ:</strong> {{ $customer->getNationalIdentifier() }}</p>
            <a href="/vehicles/create?owner={{ $customer->id }}" class="btn btn-success">
                <i class="bi bi-car-front-fill"></i> Adicionar Veículo
            </a>
        </div>
    </div>
@endsection
