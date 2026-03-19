@extends('layouts.app')
@section('title', 'Nova Ordem de Serviço')

@section('content')
    <x-header icon="bi-journal-check" title="Nova Ordem de Serviço" subtitle="Criar uma ordem de serviço">
        <a class="btn btn-light btn-icon border" href="{{ route('service-orders.index') }}" title="Voltar"><i class="bi bi-arrow-left"></i></a>
    </x-header>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <form method="POST" action="{{ route('service-orders.store') }}" class="card card-small p-3">
        @csrf
        <div class="row g-3">
            
            <div class="col-md-4">
                <label class="form-label">Código</label>
                <input name="code" class="form-control" value="{{ old('code', 'OS-'.uniqid()) }}" required>
            </div>
            
            <div class="col-md-4">
                <x-autocomplete 
                    url="{{ route('search.customers') }}" 
                    data-key="name"
                    placeholder="Digite nome ou CPF"
                    label="Cliente:"
                    name="customer_id" 
                    id="customer_autocomplete"
                    value="{{ old('customer') }}"
                    required
                />
            </div>
            
            <div class="col-md-4">
                <label class="form-label" for="vehicle_id">Veículo</label>
                <select name="vehicle_id" id="vehicle_id" class="form-select" required disabled>
                    <option value="">Selecione um cliente primeiro</option>
                </select>
                @error('vehicle_id')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
<div class="col-md-6">
    <label class="form-label">Funcionários Envolvidos (Opcional)</label>
    
    <div id="employee-autocomplete-container">
        <x-autocomplete 
            url="{{ route('employees.search') }}" 
            data-key="name"
            placeholder="Buscar por nome ou CPF do funcionário"
            label="" {{-- Deixamos o label em branco para usar o form-label acima --}}
            name="employee_search" {{-- Este é apenas para busca, não será enviado --}}
            id="employee_autocomplete"
        />
    </div>

    <div class="card p-2 mt-2" id="selected_employees_list">
        <span id="no_employee_selected" class="text-muted small">Nenhum funcionário adicionado.</span>
    </div>

    <div id="employee_ids_container" class="d-none">
    </div>
</div>

            <div class="col-md-4">
                <label class="form-label">Status</label>
                <input name="status" class="form-control" value="{{ old('status', 'Pendente') }}" required>
            </div>
            
            <div class="col-md-4">
                <label class="form-label" for="scheduledDate">Data Agendada</label>
                <input type="date" name="scheduledDate" class="form-control" value="{{ old('scheduledDate', now()->format('Y-m-d')) }}">
            </div>
            
            <div class="col-12">
                <label class="form-label" for="observation">Observações</label>
                <textarea name="observation" id="observation" class="form-control" rows="3">{{ old('observation') }}</textarea>
            </div>
            
            <div class="col-md-2">
                <x-money-input name="value" label="Valor Inicial" required="true" value="{{ old('value', '0.00') }}" />
            </div>
            <div class="col-md-2">
                <x-money-input name="discount" label="Desconto" required="true" value="{{ old('discount', '0.00') }}" />
            </div>
        </div>

        <div class="mt-4">
            <button class="btn btn-primary" type="submit"><i class="bi bi-save"></i> Criar Ordem de Serviço</button>
            <a class="btn btn-secondary" href="{{ route('service-orders.index') }}">Cancelar</a>
        </div>
    </form>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const customerInput = document.getElementById('customer_id-input');
            const customerHidden = document.querySelector('[name="customer"]');
            const vehicleSelect = document.getElementById('vehicle_id');
            const vehicleApiUrlTemplate = "{{ route('vehicles.byCustomer', ['customer' => 'CUSTOMER_ID']) }}";

            function loadVehicles(customerId) {
                console.log('load vehicles', customerId);
                
                vehicleSelect.innerHTML = '';
                vehicleSelect.disabled = true;

                if (!customerId) {
                    vehicleSelect.innerHTML = '<option value="">Selecione um cliente primeiro</option>';
                    return;
                }

                const url = vehicleApiUrlTemplate.replace('CUSTOMER_ID', customerId);

                fetch(url)
                    .then(response => response.json())
                    .then(vehicles => {
                        let options = '<option value="">-- Selecione o Veículo --</option>';
                        
                        if (vehicles.length > 0) {
                            vehicles.forEach(vehicle => {
                                options += `<option value="${vehicle.id}">${vehicle.plate} (${vehicle.brand} ${vehicle.model})</option>`;
                            });
                            vehicleSelect.disabled = false;
                        } else {
                            options = '<option value="">Cliente sem veículo cadastrado.</option>';
                        }
                        vehicleSelect.innerHTML = options;
                    })
                    .catch(error => {
                        console.error('Erro ao buscar veículos:', error);
                        vehicleSelect.innerHTML = '<option value="">Erro ao carregar veículos.</option>';
                    });
            }

            customerInput.addEventListener('autocomplete:select', function(event) {
                const customerId = event.detail.id;
                loadVehicles(customerId);
            });
            
            customerInput.addEventListener('input', function() {
                console.log(customerInput.value);
                if (customerInput.value.trim() === '' || customerHidden.value === '') {
                    loadVehicles(null);
                }
                console.log('b');
                
            });

            if (customerHidden.value) {
                console.log('c');
                loadVehicles(customerHidden.value);
            }
        });
    </script>
@endpush