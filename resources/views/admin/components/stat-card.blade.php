@props(['title', 'value', 'variant' => 'blue', 'subtitle' => null])

<div class="admin-stat-card {{ $variant }}">
    <div class="stat-title">{{ $title }}</div>
    <div class="stat-value">{{ $value }}</div>
    @if($subtitle)
        <div style="font-size:0.8rem;color:rgba(255,255,255,0.7);margin-top:6px;">{{ $subtitle }}</div>
    @endif
</div>
