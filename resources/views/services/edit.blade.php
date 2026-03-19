@extends('layouts.app')
@section('title', 'Editar Serviço')
@section('content')
    <x-header icon="bi-gear-fill" title="Editar Serviço" subtitle="Atualizar detalhes do serviço">
        <a class="btn btn-light btn-icon border" href="{{ route('services.index') }}" title="Voltar"><i class="bi bi-arrow-left"></i></a>
    </x-header>

    <form method="POST" action="{{ route('services.update', $service) }}" class="card card-small p-3">
        @csrf
        @method('PUT')
        <div class="row g-3">
            <!-- <div class="col-12">
                <label class="form-label">Template (opcional)</label>
                <select id="service_template_select" name="service_template_id" class="form-select mb-3" data-templates='@json($templates ?? collect())'>
                    <option value="">-- nenhum --</option>
                    @foreach($templates ?? collect() as $t)
                        <option value="{{ $t->id }}" {{ $service->service_template_id == $t->id ? 'selected' : '' }}>{{ $t->code }} - {{ $t->description }}</option>
                    @endforeach
                </select>
            </div> -->
            <div class="col-md-4"><label class="form-label">Código</label><input name="code" value="{{ $service->code }}" class="form-control" required></div>
            <div class="col-md-8"><label class="form-label">Descrição</label><input name="description" value="{{ $service->description }}" class="form-control" required></div>
            <div class="col-md-4"><label class="form-label">Status</label><input name="status" value="{{ $service->status }}" class="form-control"></div>
            {{-- O label "Value" no componente foi traduzido para "Valor" na definição da chamada. --}}
            <div class="col-md-4"><x-money-input name="value" :value="$service->value ?? 0" label="Valor" /></div>
        </div>

        <div class="mt-4">
            <button class="btn btn-primary"><i class="bi bi-save"></i> Salvar</button>
            <a class="btn btn-secondary" href="{{ route('services.index') }}">Cancelar</a>
        </div>
    </form>

    <script>
        (function(){
            const sel = document.getElementById('service_template_select');
            if (!sel) return;
            let templates = [];
            try { templates = JSON.parse(sel.dataset.templates || '[]'); } catch(e) { templates = []; }
            const map = {};
            (templates || []).forEach(t => map[t.id] = t);
            function formatCents(cents){ const s = String(cents || 0).padStart(3,'0'); return s.replace(/(\d+)(\d{2})$/, function(_, a, b){ return a.replace(/\B(?=(\d{3})+(?!\d))/g, '.') + ',' + b; }); }
            sel.addEventListener('change', function(e){
                const id = e.target.value;
                if (!id) return;
                const t = map[id];
                if (!t) return;
                const codeEl = document.querySelector('[name="code"]'); if (codeEl) codeEl.value = t.code || '';
                const descEl = document.querySelector('[name="description"]'); if (descEl) descEl.value = t.description || '';
                const hidden = document.querySelector('input[type="hidden"][name="value"]');
                if (hidden) {
                    hidden.value = t.value || 0;
                    const vis = document.getElementById(hidden.id.replace('_hidden',''));
                    if (vis) vis.value = formatCents(t.value || 0);
                }
            });
        })();
    </script>
@endsection
