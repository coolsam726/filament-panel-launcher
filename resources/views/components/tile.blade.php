@props([
    'panel',
])

@php
    /** @var \Coolsam\PanelLauncher\Data\LauncherPanel $panel */
    $tag = filled($panel->url) ? 'a' : 'div';
@endphp

<{{ $tag }}
    @if ($panel->url)
        href="{{ $panel->url }}"
    @endif
    class="fi-panel-launcher-item{{ $panel->isCurrent ? ' is-current' : '' }}"
    style="--fi-panel-launcher-accent: {{ $panel->accent }}"
    @if ($panel->isCurrent) aria-current="page" @endif
>
    <span class="fi-panel-launcher-tile">
        <x-panel-launcher::icon
            :icon="$panel->icon"
            :kind="$panel->iconKind"
            :accent="$panel->accent"
        />
    </span>
    <span class="fi-panel-launcher-label">
        {{ $panel->label }}
        @if ($panel->isCurrent)
            <span class="sr-only">({{ __('filament-panel-launcher::launcher.current') }})</span>
        @endif
    </span>
</{{ $tag }}>
