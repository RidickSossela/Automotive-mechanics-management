@props(['title' => null, 'subtitle' => null])
<div {{ $attributes->merge(['class' => 'card card-small']) }}>
    @if($title)
        <div class="card-body header-card">
            <div class="title"><strong>{{ $title }}</strong>@if($subtitle)<div class="text-muted small">{{ $subtitle }}</div>@endif</div>
            <div>{{ $slot }}</div>
        </div>
    @else
        <div class="card-body">{{ $slot }}</div>
    @endif
</div>
