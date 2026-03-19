@extends('layouts.app')
@section('title', 'Produtos')
@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1>Produtos</h1>
        <a class="btn btn-primary" href="{{ route('products.create') }}">Novo Produto</a>
    </div>

    <form method="GET" class="row g-2 mb-3">
        <div class="col-auto"><input name="code" value="{{ request('code') }}" class="form-control" placeholder="Código"></div>
        <div class="col-auto"><button class="btn btn-outline-secondary">Filtrar</button></div>
    </form>

    <table class="table table-striped">
        <thead><tr><th>#</th><th>Código</th><th>Descrição</th><th></th></tr></thead>
        <tbody>
        @foreach($products as $p)
            <tr>
                <td>{{ $p->id }}</td>
                <td>
                    {{ $p->code }}
                </td>
                <td>{{ $p->description }}</td>
                <td><x-actions :show-url="route('products.show', $p)" :edit-url="route('products.edit', $p)" :delete-url="route('products.destroy', $p)" /></td>
            </tr>
        @endforeach
        </tbody>
    </table>
    {{ $products->links() }}
@endsection
