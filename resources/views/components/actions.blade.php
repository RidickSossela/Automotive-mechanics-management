@props([
    'create' => null,
    'showUrl' => null,
    'editUrl' => null,
    'deleteUrl' => null,
    'confirmMessage' => 'Tem certeza de que deseja excluir este item?'
])

<div class="d-inline-flex gap-1 align-items-center">
    @if($create)
        <a href="{{ $create }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Novo</a>
    @endif

    @if($showUrl)
        <a href="{{ $showUrl }}" class="btn btn-light btn-icon border" title="Mais detalhes"><i class="bi bi-eye-fill"></i></a>
    @endif

    @if($editUrl)
        <a href="{{ $editUrl }}" class="btn btn-light btn-icon border" title="Editar"><i class="bi bi-pencil-fill"></i></a>
    @endif

    @if($deleteUrl)
        <form method="POST" action="{{ $deleteUrl }}" class="d-inline" onsubmit="return confirm('{{ $confirmMessage }}');">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger btn-icon border" title="Delete"><i class="bi bi-trash-fill"></i></button>
        </form>
    @endif
</div>
