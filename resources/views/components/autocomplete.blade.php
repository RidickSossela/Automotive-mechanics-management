<div 
    class="autocomplete-container" 
    data-autocomplete-url="{{ $url }}" 
    data-autocomplete-key="{{ $dataKey }}"
    {{ $attributes }}>

    <label class="form-label" for="{{ $name }}-input">{{ $label }}</label>
    
    <input 
        type="text" 
        id="{{ $name }}-input" 
        data-autocomplete-input 
        data-autocomplete-target="input"  {{-- Novo seletor --}}
        placeholder="{{ $placeholder }}"
        class="form-control"
        value="{{ $displayValue ?? old($name.'-input') }}"
        name="{{ $name }}-input-display"
    >
    
    <ul class="autocomplete-list" data-autocomplete-list data-autocomplete-target="list"></ul>
    
    <input 
        type="hidden" 
        name="{{ $name }}" 
        data-autocomplete-target="hidden"
        value="{{ $value ?? '' }}" 
    >
</div>