@extends('layouts.app')
@section('title', 'Editar Produto')
@section('content')
    <x-header icon="bi-box-seam" title="Editar Produto" subtitle="Atualizar detalhes do produto">
        <a class="btn btn-light btn-icon border" href="{{ route('products.index') }}" title="Voltar"><i class="bi bi-arrow-left"></i></a>
    </x-header>

    <form method="POST" action="{{ route('products.update', $product) }}" class="card card-small p-3">
                @csrf
                @method('PUT')
                <div class="row g-3">
                    <div class="col-md-3"><label class="form-label">Código</label><input name="code" value="{{ $product->code }}" class="form-control" required></div>
                    <div class="col-md-5"><label class="form-label">Descrição</label><input name="description" value="{{ $product->description }}" class="form-control" required></div>
                    <div class="col-md-2"><label class="form-label">Estoque</label><input name="stock" type="number" value="{{ $product->stock }}" class="form-control" required></div>
                    <div class="col-md-2">
                        <x-money-input name="unitPrice" :value="$product->unitPrice ?? 0" label="Preço" required="true" />
                    </div>
                </div>

                <div class="mt-4">
                    <button class="btn btn-primary"><i class="bi bi-save"></i> Salvar</button>
                    <a class="btn btn-secondary" href="{{ route('products.index') }}">Cancelar</a>
                </div>
            </form>
        <script>
            (function(){
                const sel = document.getElementById('product_template_select');
                if (!sel) return;
                let templates = [];
                try { templates = JSON.parse(sel.dataset.templates || '[]'); } catch(e) { templates = []; }
                const map = {};
                (templates || []).forEach(t => map[t.id] = t);
                function formatCents(cents){ const s = String(cents || 0).padStart(3,'0'); return s.replace(/(\d+)(\d{2})$/, function(_, a, b){ return a.replace(/\B(?=(\d{3})+(?!\d))/g, '.') + ',' + b; }); }
                sel.addEventListener('change', function(e){ const id = e.target.value; if (!id) return; const t = map[id]; if (!t) return; document.querySelector('[name="code"]').value = t.code || ''; document.querySelector('[name="description"]').value = t.description || ''; document.querySelector('[name="quantity"]').value = t.quantity || 1; const hidden = document.querySelector('input[type="hidden"][name="price"]'); if (hidden) { hidden.value = t.price || 0; const vis = document.getElementById(hidden.id.replace('_hidden','')); if (vis) vis.value = formatCents(t.price || 0); } });
            })();
        </script>
@endsection
