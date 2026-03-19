@extends('layouts.app')

@section('title', 'Novo Cliente')

@section('content')
    <x-header icon="bi-people-fill" title="Novo Cliente" subtitle="Adicione um novo cliente">
        <a class="btn btn-light btn-icon border" href="{{ route('customers.index') }}" title="Voltar"><i class="bi bi-arrow-left"></i></a>
    </x-header>

    <form method="POST" action="{{ route('customers.store') }}" class="card card-small p-3">
        @csrf
        <div class="mb-3 form-group">
            <label class="form-label">Tipo</label>
            <select id="type" name="type" class="form-select">
                <option value="person" {{ old('type', 'person') === 'person' ? 'selected' : '' }}>Pessoa Física</option>
                <option value="company" {{ old('type') === 'company' ? 'selected' : '' }}>Pessoa Jurídica</option>
            </select>
            @error('type')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>

        <div id="person-fields">
            <div class="mb-3 form-group">
                <label class="form-label">CPF</label>
                <input type="text" name="person[nationalId]" id="person_nationalId" class="form-control {{ $errors->has('person.nationalId') ? 'is-invalid' : '' }}" required value="{{ old('person.nationalId') }}">
                @if($errors->has('person.nationalId'))
                    <div class="invalid-feedback">{{ $errors->first('person.nationalId') }}</div>
                @else
                    <div class="invalid-feedback" id="person_nationalId_feedback"></div>
                @endif
                <label class="form-label">Nome</label>
                <input type="text" name="person[firstName]" class="form-control {{ $errors->has('person.firstName') ? 'is-invalid' : '' }}" value="{{ old('person.firstName') }}">
                @if($errors->has('person.firstName'))
                    <div class="invalid-feedback">{{ $errors->first('person.firstName') }}</div>
                @endif
            </div>
            <div class="mb-3 form-group">
                <label class="form-label">Sobrenome</label>
                <input type="text" name="person[lastName]" class="form-control {{ $errors->has('person.lastName') ? 'is-invalid' : '' }}" value="{{ old('person.lastName') }}">
                @if($errors->has('person.lastName'))
                    <div class="invalid-feedback">{{ $errors->first('person.lastName') }}</div>
                @endif
            </div>
        </div>

        <div id="company-fields" style="display:none">
            <div id="company-new">
                <div class="mb-3 form-group">
                    <label class="form-label">CNPJ</label>
                    <input type="text" name="company[nationalId]" id="company_nationalId" class="form-control {{ $errors->has('company.nationalId') ? 'is-invalid' : '' }}" required value="{{ old('company.nationalId') }}">
                    @if($errors->has('company.nationalId'))
                        <div class="invalid-feedback">{{ $errors->first('company.nationalId') }}</div>
                    @else
                        <div class="invalid-feedback" id="company_nationalId_feedback"></div>
                    @endif
                </div>
                <div class="mb-3 form-group">
                    <label class="form-label">Nome da Empresa</label>
                    <input type="text" name="company[name]" id="company_name" class="form-control {{ $errors->has('company.name') ? 'is-invalid' : '' }}" required value="{{ old('company.name') }}">
                    @if($errors->has('company.name'))
                        <div class="invalid-feedback">{{ $errors->first('company.name') }}</div>
                    @else
                        <div class="invalid-feedback" id="company_name_feedback"></div>
                    @endif
                </div>
            </div>
        </div>

        <div class="mt-3">
            <button class="btn btn-primary">Salvar</button> {{-- Corrigido: Savar -> Salvar --}}
            <a class="btn btn-secondary" href="{{ route('customers.index') }}">Cancelar</a>
        </div>
    </form>

    <script>
        const typeSelect = document.getElementById('type');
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
            const fistName = document.querySelector('[name="person[firstName]"]');
            const lastName = document.querySelector('[name="person[lastName]"]');
            const nationalId = document.getElementById('person_nationalId');
            if (nationalId) {
                nationalId.disabled = !enabled;
                if (enabled) nationalId.setAttribute('required', 'required'); else nationalId.removeAttribute('required');
            }
            if (fistName) fistName.disabled = !enabled;
            if (lastName) lastName.disabled = !enabled;

        }

        function toggleCreate() {
            if (typeSelect.value === 'company') {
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

        typeSelect.addEventListener('change', toggleCreate);
        toggleCreate();

        const form = document.querySelector('form');
        function clearValidation() {
            document.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
            document.querySelectorAll('.invalid-feedback').forEach(el => { if (!el.textContent) el.style.display = 'none'; });
        }

        function setInvalid(el, message) {
            el.classList.add('is-invalid');
            const fb = el.parentElement.querySelector('.invalid-feedback');
            if (fb) { fb.textContent = message; fb.style.display = 'block'; }
        }

        form.addEventListener('submit', (e) => {
            clearValidation();
            const type = typeSelect.value;
            let hasError = false;
            if (type === 'person') {
                const f1 = document.querySelector('[name="person[firstName]"]');
                const f2 = document.querySelector('[name="person[lastName]"]');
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
    </script>
@endsection