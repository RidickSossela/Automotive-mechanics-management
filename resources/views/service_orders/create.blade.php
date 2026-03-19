@extends('layouts.app')
@section('title', 'Nova Ordem de Serviço')
@section('content')
    <x-header icon="bi-journal-check" title="Nova Ordem de Serviço" subtitle="Criar uma ordem de serviço">
        <a class="btn btn-light btn-icon border" href="{{ route('service-orders.index') }}" title="Voltar"><i class="bi bi-arrow-left"></i></a>
    </x-header>

    <form method="POST" action="{{ route('service-orders.store') }}" class="card card-small p-3">
        @csrf
        <div class="row g-3">
            <div class="col-md-4"><label class="form-label">Código</label><input name="code" class="form-control" required></div>
            <div class="col-md-4">
                <x-autocomplete 
                    url="{{ route('search.customers') }}" 
                    data-key="name"
                    placeholder="Digite nome de pessoa ou empresa"
                    label="Cliente:"
                    name="customer"
                />
            </div>
            <div class="col-md-4">
                <label class="form-label">Veículo</label>
                <select name="vehicle_id" class="form-select" required>
                    @foreach($vehicles as $v)
                        <option value="{{ $v->id }}">{{ $v->plate }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-4">
                <label class="form-label">Funcionário</label>
                <select name="employee_id" class="form-select">
                    <option value="">--</option>
                    @foreach($employees as $e)
                        <option value="{{ $e->id }}">{{ $e->person->firstName ?? '' }} {{ $e->person->lastName ?? '' }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-4"><label class="form-label">Status</label><input name="status" class="form-control" value="Pendente"></div>
            <div class="col-md-2"><x-money-input name="value" label="Valor" required="true" /></div>
            <div class="col-md-2"><x-money-input name="discount" label="Desconto" required="true" /></div>        
        </div>

        <div class="mt-4">
            <button class="btn btn-primary"><i class="bi bi-save"></i> Salvar</button>
            <a class="btn btn-secondary" href="{{ route('service-orders.index') }}">Cancelar</a>
        </div>
    </form>

@endsection
