@extends('layouts.app')
@section('title', 'Editar Ordem de Serviço')
@section('content')
    <x-header icon="bi-journal-check" title="Editar Ordem de Serviço" subtitle="Atualizar detalhes da ordem">
        <a class="btn btn-light btn-icon border" href="{{ route('service-orders.index') }}" title="Voltar"><i class="bi bi-arrow-left"></i></a>
    </x-header>

    <form method="POST" action="{{ route('service-orders.update', $serviceOrder) }}" class="card card-small p-3">
        @csrf
        @method('PUT')
        <div class="row g-3">
            <div class="col-md-4"><label class="form-label">Código</label><input name="code" value="{{ $serviceOrder->code }}" class="form-control" required></div>
            <div class="col-md-4"><label class="form-label">Status</label><input name="status" value="{{ $serviceOrder->status }}" class="form-control"></div>
            <div class="col-md-2"><x-money-input name="value" :value="$serviceOrder->value ?? 0" label="Valor" /></div>
            <div class="col-md-2"><x-money-input name="discount" :value="$serviceOrder->discount ?? 0" label="Desconto" /></div>
        </div>

        <div class="mt-4">
            <button class="btn btn-primary"><i class="bi bi-save"></i> Salvar</button>
            <a class="btn btn-secondary" href="{{ route('service-orders.index') }}">Cancelar</a>
        </div>
    </form>
@endsection
