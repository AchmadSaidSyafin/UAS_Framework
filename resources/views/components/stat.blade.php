@props(['icon', 'label', 'value', 'color' => 'green'])
<div class="card h-100">
    <div class="stat-card">
        <div class="stat-icon {{ $color }}"><i class="bi {{ $icon }}"></i></div>
        <div>
            <div class="stat-value">{{ $value }}</div>
            <div class="stat-label">{{ $label }}</div>
        </div>
    </div>
</div>
