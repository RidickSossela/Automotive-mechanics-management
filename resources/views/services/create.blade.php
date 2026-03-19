@extends('layouts.app')
@section('title', 'New Service')
@section('content')
    <x-header icon="bi-gear-fill" title="Novo serviço" subtitle="Adicionar um serviço" >
        <a class="btn btn-light btn-icon border" href="{{ route('services.index') }}" title="Voltar"><i class="bi bi-arrow-left"></i></a>
    </x-header>

    <form method="POST" action="{{ route('services.store') }}" class="card card-small p-3">
                @csrf
                <div class="row g-3">
                    <div class="col-md-4"><label class="form-label">Codigo</label><input name="code" class="form-control" required></div>
                    <div class="col-md-8"><label class="form-label">Descrição</label><input name="description" class="form-control" required></div>
                    <div class="col-md-3"><label class="form-label">Status</label><input name="status" class="form-control"></div>
                    <div class="col-md-3"><x-money-input name="value" label="Valor" /></div>
                    <div class="col-md-2"><x-money-input name="discount" label="Desconto" required="true" /></div>
                </div>

                <div class="mt-4">
                    <button class="btn btn-primary"><i class="bi bi-save"></i> Salvar</button>
                    <a class="btn btn-secondary" href="{{ route('services.index') }}">Cancelar</a>
                </div>
            </form>
@endsection
