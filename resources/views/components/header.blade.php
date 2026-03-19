@props(['icon' => null, 'title' => null, 'subtitle' => null])
<div class="card mb-3 card-small">
  <div class="card-body header-card">
    <div class="title">
      @if($icon)
        <i class="bi {{ $icon }} fs-4 text-muted"></i>
      @endif
      <div>
        <h5 class="mb-0">{{ $title }}</h5>
        @if($subtitle)
          <small class="text-muted">{{ $subtitle }}</small>
        @endif
      </div>
    </div>
    <div>
      {{ $slot }}
    </div>
  </div>
</div>