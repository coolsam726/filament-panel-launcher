@props([
    'icon',
    'kind',
    'accent' => '#6366f1',
])

@php
    use Coolsam\PanelLauncher\Enums\IconKind;

    $kindEnum = $kind instanceof IconKind ? $kind : IconKind::tryFrom((string) $kind) ?? IconKind::Html;
@endphp

@if ($kindEnum === IconKind::Heroicon)
    <span class="fi-panel-launcher-tile-wash" style="--fi-panel-launcher-accent: {{ $accent }}">
        <span class="fi-panel-launcher-glyph">
            {{ \Filament\Support\generate_icon_html($icon, attributes: (new \Illuminate\View\ComponentAttributeBag)->class(['fi-panel-launcher-glyph-svg'])) }}
        </span>
    </span>
@elseif ($kindEnum === IconKind::Image)
    <span class="fi-panel-launcher-glyph is-rich">
        <img src="{{ $icon }}" alt="" />
    </span>
@else
    <span class="fi-panel-launcher-glyph is-rich">
        {!! $icon instanceof \Illuminate\Contracts\Support\Htmlable ? $icon->toHtml() : $icon !!}
    </span>
@endif
