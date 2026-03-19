@extends('layouts.app')

@section('title', 'Editar Cliente')

@section('content')
    <x-header icon="bi-people-fill" title="Editar Cliente" subtitle="Atualize os detalhes do cliente">
        <a class="btn btn-light btn-icon border" href="{{ route('customers.index') }}" title="Voltar"><i class="bi bi-arrow-left"></i></a>
    </x-header>

    <form method="POST" action="{{ route('customers.update', $customer) }}" class="card card-small p-3">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label class="form-label">Tipo</label>
            <input type="text" class="form-control" value="{{ $customer->person ? 'Pessoa Física' : 'Pessoa Jurídica' }}" disabled>
            <input type="hidden" name="type" value="{{ old('type', $customer->person ? 'person' : 'company') }}">
        </div>

        <div id="person-fields">
            <div class="mb-3 form-group">
                <label class="form-label">CPF</label>
                <input type="text" name="person[nationalId]" id="person_nationalId" class="form-control {{ $errors->has('person.nationalId') ? 'is-invalid' : '' }}" required value="{{ old('person.nationalId', $customer->person->nationalId ?? '') }}">
                @if($errors->has('person.nationalId'))
                    <div class="invalid-feedback">{{ $errors->first('person.nationalId') }}</div>
                @else
                    <div class="invalid-feedback" id="person_nationalId_feedback"></div>
                @endif
                <label class="form-label">Nome</label>
                <input id="person_firstName" type="text" name="person[firstName]" value="{{ old('person.firstName', $customer->person->firstName ?? '') }}" class="form-control {{ $errors->has('person.firstName') ? 'is-invalid' : '' }}">
                @if($errors->has('person.firstName'))
                    <div class="invalid-feedback">{{ $errors->first('person.firstName') }}</div>
                @else
                    <div class="invalid-feedback" id="person_firstName_feedback"></div>
                @endif
            </div>

            <div class="mb-3 form-group">
                <label class="form-label">Sobrenome</label>
                <input id="person_lastName" type="text" name="person[lastName]" value="{{ old('person.lastName', $customer->person->lastName ?? '') }}" class="form-control {{ $errors->has('person.lastName') ? 'is-invalid' : '' }}">
                @if($errors->has('person.lastName'))
                    <div class="invalid-feedback">{{ $errors->first('person.lastName') }}</div>
                @else
                    <div class="invalid-feedback" id="person_lastName_feedback"></div>
                @endif
            </div>
        </div>

        <div id="company-fields" style="display:none">
            <div id="company-new">
                <div class="mb-3 form-group">
                    <label class="form-label">CNPJ</label>
                    <input id="company_nationalId" type="text" name="company[nationalId]" value="{{ old('company.nationalId', $customer->company->nationalId ?? '') }}" class="form-control {{ $errors->has('company.nationalId') ? 'is-invalid' : '' }}" required>
                    @if($errors->has('company.nationalId'))
                        <div class="invalid-feedback">{{ $errors->first('company.nationalId') }}</div>
                    @else
                        <div class="invalid-feedback" id="company_nationalId_feedback"></div>
                    @endif
                </div>
                <div class="mb-3 form-group">
                    <label class="form-label">Nome da Empresa</label>
                    <input id="company_name" type="text" name="company[name]" value="{{ old('company.name', $customer->company->name ?? '') }}" class="form-control {{ $errors->has('company.name') ? 'is-invalid' : '' }}" required>
                    @if($errors->has('company.name'))
                        <div class="invalid-feedback">{{ $errors->first('company.name') }}</div>
                    @else
                        <div class="invalid-feedback" id="company_name_feedback"></div>
                    @endif
                </div>
            </div>
        </div>

        <div class="mt-3">
            <button class="btn btn-primary">Salvar</button>
            <a class="btn btn-secondary" href="{{ route('customers.index') }}">Cancelar</a>
        </div>
    </form>

    <script>
        const typeSelect = document.querySelector('input[name="type"]');
        const personFields = document.getElementById('person-fields');
        const companyFields = document.getElementById('company-fields');

        function setCompanyEnabled(enabled) {
            const cn = document.getElementById('company_nationalId');
            const nm = document.getElementById('company_name');
            if (cn) {
                cn.disabled = !enabled;
                if (enabled) cn.setAttribute('required', 'required'); else cn.removeAttribute('required');
            }
            if (nm) {
                nm.disabled = !enabled;
                if (enabled) nm.setAttribute('required', 'required'); else nm.removeAttribute('required');
            }
        }

        function setPersonEnabled(enabled) {
            const f1 = document.getElementById('person_firstName');
            const f2 = document.getElementById('person_lastName');
            if (f1) f1.disabled = !enabled;
            if (f2) f2.disabled = !enabled;
        }

        function toggleEdit() {
            if (typeSelect && typeSelect.value === 'company') {
                personFields.style.display = 'none';
                companyFields.style.display = 'block';
                setCompanyEnabled(true);
                setPersonEnabled(false);
            } else {
                personFields.style.display = 'block';
                companyFields.style.display = 'none';
                setCompanyEnabled(false);
                setPersonEnabled(true);
            }
        }

        const form = document.querySelector('form');
        function clearValidation() { document.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid')); }
        function setInvalid(el, message) { el.classList.add('is-invalid'); const fb = el.parentElement.querySelector('.invalid-feedback'); if (fb) { fb.textContent = message; fb.style.display = 'block'; } }

        form.addEventListener('submit', (e) => {
            clearValidation();
            const type = typeSelect ? typeSelect.value : '{{ $customer->person ? "person" : "company" }}';
            let hasError = false;
            if (type === 'person') {
                const f1 = document.getElementById('person_firstName');
                const f2 = document.getElementById('person_lastName');
                if (!f1.value.trim()) { setInvalid(f1, 'O nome é obrigatório'); hasError = true; }
                if (!f2.value.trim()) { setInvalid(f2, 'O sobrenome é obrigatório'); hasError = true; }
            } else {
                const cn = document.getElementById('company_nationalId');
                const nm = document.getElementById('company_name');
                if (!cn.value.trim() || cn.value.trim().length < 6) { setInvalid(cn, 'Forneça um CNPJ válido'); hasError = true; }
                if (!nm.value.trim()) { setInvalid(nm, 'O nome da empresa é obrigatório'); hasError = true; }
            }

            if (hasError) {
                e.preventDefault();
                const firstInvalid = document.querySelector('.is-invalid');
                if (firstInvalid) firstInvalid.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
        });

        toggleEdit();
    </script>
@endsection