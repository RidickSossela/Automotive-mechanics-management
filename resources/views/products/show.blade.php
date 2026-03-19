@extends('layouts.app')
@section('title', 'Produto')
@section('content')
    <x-header icon="bi-box-seam" title="Produto {{ $product->code ?? $product->id }}" subtitle="Detalhes">
        <a class="btn btn-light btn-icon border" href="{{ route('products.index') }}" title="Voltar"><i class="bi bi-arrow-left"></i></a>
        <a class="btn btn-light btn-icon border" href="{{ route('products.edit', $product) }}" title="Editar"><i class="bi bi-pencil-fill"></i></a>
    </x-header>

    <div class="card card-small">
        <div class="card-body">
            <p><strong>Code:</strong> {{ $product->code }}</p>
            <p><strong>Descrição:</strong> {{ $product->description }}</p>
            <p><strong>Quantidade:</strong> {{ $product->stock }}</p>
            <p><strong>Preço:</strong> {{ number_format(($product->unitPrice ?? 0) / 100, 2, ',', '.') }}</p>
        </div>
    </div>
@endsection
