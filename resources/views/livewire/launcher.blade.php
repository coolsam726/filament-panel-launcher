@php
    use Filament\Support\Facades\FilamentAsset;
@endphp

@assets
    <link
        rel="stylesheet"
        href="{{ FilamentAsset::getStyleHref('panel-launcher', 'coolsam/filament-panel-launcher') }}"
        data-panel-launcher
    />
@endassets

<div
    wire:ignore.self
    class="fi-panel-launcher"
    x-data="{
        open: false,
        openLauncher() {
            this.open = true
            document.body.classList.add('fi-panel-launcher-open')
            this.$nextTick(() => this.$refs.waffle?.focus())
        },
        closeLauncher() {
            this.open = false
            document.body.classList.remove('fi-panel-launcher-open')
            this.$refs.waffle?.focus()
        },
        toggleLauncher() {
            this.open ? this.closeLauncher() : this.openLauncher()
        },
    }"
    x-on:keydown.escape.window="if (open) closeLauncher()"
>
    <button
        type="button"
        class="fi-panel-launcher-waffle"
        x-ref="waffle"
        x-bind:aria-expanded="open.toString()"
        aria-controls="fi-panel-launcher-panel"
        x-bind:aria-label="open
            ? @js(__('filament-panel-launcher::launcher.close'))
            : @js(__('filament-panel-launcher::launcher.open'))"
        x-on:click="toggleLauncher()"
    >
        <span class="fi-panel-launcher-waffle-icon" aria-hidden="true">
            {!! $waffleSvg !!}
        </span>
    </button>

    {{--
        Odoo-style: covers sidebar + main only (below the Filament topbar).
        Topbar stays interactive; waffle toggles open/close (no separate chrome header).
    --}}
    <div
        id="fi-panel-launcher-panel"
        class="fi-panel-launcher-panel"
        role="dialog"
        aria-modal="true"
        aria-label="{{ __('filament-panel-launcher::launcher.applications') }}"
        x-show="open"
        x-cloak
        x-transition:enter="fi-panel-launcher-transition"
        x-transition:enter-start="fi-panel-launcher-transition-out"
        x-transition:enter-end="fi-panel-launcher-transition-in"
        x-transition:leave="fi-panel-launcher-transition fi-panel-launcher-transition-leave"
        x-transition:leave-start="fi-panel-launcher-transition-in"
        x-transition:leave-end="fi-panel-launcher-transition-out"
        style="
            display: none;
            --fi-panel-launcher-bg: {{ $background }};
            --fi-panel-launcher-bg-dark: {{ $darkBackground }};
        "
    >
        <div class="fi-panel-launcher-backdrop" aria-hidden="true"></div>

        <div class="fi-panel-launcher-body">
            @if ($panels->isEmpty())
                <p class="fi-panel-launcher-empty">{{ __('filament-panel-launcher::launcher.empty') }}</p>
            @else
                <ul class="fi-panel-launcher-grid">
                    @foreach ($panels as $panel)
                        <li style="--fi-panel-launcher-i: {{ $loop->index }}">
                            <x-panel-launcher::tile :panel="$panel" />
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>
</div>
