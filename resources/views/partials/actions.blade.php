<div class="d-flex gap-1 align-items-center">
    <x-button-icon href="{{ $showUrl }}" icon="bi-eye-fill text-primary" title="View" />
    <x-button-icon href="{{ $editUrl }}" icon="bi-pencil-fill text-secondary" title="Edit" />
    <form method="POST" action="{{ $deleteUrl }}" style="display:inline" onsubmit="return confirm('Delete?')">
        @csrf
        @method('DELETE')
        <x-button-icon type="button" icon="bi-trash-fill text-danger" title="Delete" />
    </form>
</div>
