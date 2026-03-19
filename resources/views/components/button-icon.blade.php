@props(['href' => '#', 'icon' => '', 'title' => '', 'type' => 'link', 'class' => ''])

@if($type === 'link')
<a {{ $attributes->merge(['href' => $href, 'class' => 'btn btn-light btn-icon border ' . $class, 'title' => $title, 'aria-label' => $title]) }}>
    <i class="bi {{ $icon }}"></i>
</a>
@else
<button {{ $attributes->merge(['class' => 'btn btn-light btn-icon border ' . $class, 'title' => $title, 'aria-label' => $title]) }}>
    <i class="bi {{ $icon }}"></i>
</button>
@endif
