@props([
    'name',
    'value' => 0, // cents
    'id' => null,
    'required' => false,
    'label' => null,
])

@php
    $visibleId = $id ?? 'money_' . md5($name);
    $centsValue = $value ?? 0;
    $display = number_format($centsValue / 100, 2, ',', '.');
    $hiddenName = $name; // keep original name for form binding (cents)
    $req = $required ? 'required' : '';
@endphp

<div class="mb-3 form-group">
    @if($label)
        <label class="form-label" for="{{ $visibleId }}">{{ $label }}</label>
    @endif
    <input type="text" id="{{ $visibleId }}" data-hidden-name="{{ $hiddenName }}" class="form-control money-input" value="{{ $display }}" inputmode="numeric" autocomplete="off" {{ $req }}>
    <input type="hidden" name="{{ $hiddenName }}" id="{{ $visibleId }}_hidden" value="{{ $centsValue }}">
    <div class="invalid-feedback" style="display:none"></div>
</div>

@once
    @push('scripts')
    <script>
        // Mask money input: user types only digits; last two digits are cents.
        (function(){
            function onlyDigits(str) {
                return String(str || '').replace(/\D/g, '');
            }

            function digitsToCents(digits) {
                if (!digits) return 0;
                return parseInt(digits, 10) || 0;
            }

            function formatFromDigits(digits) {
                digits = digits || '';
                digits = digits.replace(/^0+(?=\d)/, '');
                digits = digits.padStart(3, '0');
                const len = digits.length;
                const integerPart = digits.slice(0, len - 2);
                const decimalPart = digits.slice(len - 2);
                const intWithSep = integerPart.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
                return intWithSep + ',' + decimalPart;
            }

            document.addEventListener('input', function(e){
                const el = e.target;
                if (!el.classList || !el.classList.contains('money-input')) return;
                const raw = el.value;
                const digits = onlyDigits(raw);
                const cents = digitsToCents(digits);
                const hidden = document.getElementById(el.id + '_hidden');
                if (hidden) hidden.value = cents;
                const formatted = formatFromDigits(digits);
                el.value = formatted;
                try { el.selectionStart = el.selectionEnd = el.value.length; } catch (err) { /* ignore */ }
            }, {capture: true});

            document.addEventListener('DOMContentLoaded', function(){
                document.querySelectorAll('.money-input').forEach(function(el){
                    const hidden = document.getElementById(el.id + '_hidden');
                    let digits = '';
                    if (hidden) {
                        const centsVal = String(hidden.value || '0');
                        digits = centsVal.padStart(3, '0');
                        hidden.value = digitsToCents(digits);
                    }
                    el.value = formatFromDigits(onlyDigits(digits));
                });
            });
        })();
    </script>
    @endpush
@endonce
