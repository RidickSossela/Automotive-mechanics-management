@extends('layouts.app')

@section('title', 'Customers')

@section('content')
    <x-header icon="bi-people-fill" title="Customers" subtitle="Manage your clients (Pessoa / Empresa)">
        <a class="btn btn-primary" href="{{ route('customers.create') }}"><i class="bi bi-plus-lg"></i> Novo Cliente</a>
    </x-header>

    <div class="card">
        <div class="card-body">
            <form method="GET" class="row g-2 mb-3">
                <div class="col-md-4"><input name="q" value="{{ request('q') }}" class="form-control" placeholder="Search name..."></div>
                <div class="col-md-2"><button class="btn btn-outline-secondary">Filter</button></div>
            </form>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                    <tr>
                        <th></th>
                        <th>CNPJ/CPF</th>
                        <th>Name</th>
                        
                        <th></th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($customers as $customer)
                        <tr>
                            <td>{{ $customer->getIcon() }}</td>
                            <td>{{ $customer->getNationalIdentifier() }}</td>
                            <td>{{ $customer->getDisplayName() }}</td>
                            <td class="text-end">
                                <x-actions :show-url="route('customers.show', $customer)" :edit-url="route('customers.edit', $customer)" :delete-url="route('customers.destroy', $customer)" />
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-3">{{ $customers->links() }}</div>
        </div>
    </div>
@endsection
