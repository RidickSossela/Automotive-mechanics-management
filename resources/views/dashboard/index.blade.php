@extends('layouts.app')
@section('title', 'Painel')
@section('content')
    <h1>Painel</h1>
    <div class="row g-3">
        <div class="col-md-4">
            <div class="card p-3 mb-3 card-vehicle">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="mb-0">Clientes</h6>
                        <small class="text-muted">Total registrado</small>
                    </div>
                    <div class="fs-3 text-primary">{{ $counts['customers'] }}</div>
                </div>
                <div class="mt-2"><a href="{{ route('customers.index') }}">Gerenciar</a></div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card p-3 mb-3 card-vehicle">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="mb-0">Veículos</h6>
                        <small class="text-muted">Total registrado</small>
                    </div>
                    <div class="fs-3 text-primary">{{ $counts['vehicles'] }}</div>
                </div>
                <div class="mt-2"><a href="{{ route('vehicles.index') }}">Gerenciar</a></div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card p-3 mb-3 card-vehicle">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="mb-0">Ordens</h6>
                        <small class="text-muted">Ordens de Serviço</small>
                    </div>
                    <div class="fs-3 text-primary">{{ $counts['orders'] }}</div>
                </div>
                <div class="mt-2"><a href="{{ route('service-orders.index') }}">Gerenciar</a></div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card p-3 mb-3">
                <h6 class="mb-0">Serviços</h6>
                <div class="fs-4 text-primary">{{ $counts['services'] }}</div>
                <div class="mt-2"><a href="{{ route('services.index') }}">Gerenciar</a></div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card p-3 mb-3">
                <h6 class="mb-0">Produtos</h6>
                <div class="fs-4 text-primary">{{ $counts['products'] }}</div>
                <div class="mt-2"><a href="{{ route('products.index') }}">Gerenciar</a></div>
            </div>
        </div>
    </div>
@endsection
