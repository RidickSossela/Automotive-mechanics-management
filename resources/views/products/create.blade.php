@extends('layouts.app')
@section('title', 'Novo Produto')
@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h3 class="mb-0"><i class="bi bi-box-seam me-2 text-primary"></i>Novo Produto</h3>
            <small class="text-muted">Adicionar um produto a um serviço</small>
        </div>
        <div>
            <a class="btn btn-outline-secondary" href="{{ route('products.index') }}"><i class="bi bi-arrow-left"></i> Voltar</a>
        </div>
    </div>

        <x-header icon="bi-box-seam" title="Novo Produto" subtitle="Adicionar um produto">
            <a class="btn btn-light btn-icon border" href="{{ route('products.index') }}" title="Voltar"><i class="bi bi-arrow-left"></i></a>
        </x-header>

        <form method="POST" action="{{ route('products.store') }}" class="card card-small p-3">
                @csrf
                <div class="row g-3">
                    <div class="col-md-3"><label class="form-label">Código</label><input name="code" class="form-control" required></div>
                    <div class="col-md-5"><label class="form-label">Descrição</label><input name="description" class="form-control" required></div>
                    <div class="col-md-2"><label class="form-label">Estoque</label><input name="stock" type="number" class="form-control" required></div>
                    <div class="col-md-2">
                        <x-money-input name="unitPrice" label="Preço unitario" required="true" />
                    </div>
                </div>

                <div class="mt-4">
                    <button class="btn btn-primary"><i class="bi bi-save"></i> Salvar</button>
                    <a class="btn btn-secondary" href="{{ route('products.index') }}">Cancelar</a>
                </div>
            </form>
            </div>
        </div>
@endsection
