@php
    use Filament\Support\Icons\Heroicon;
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
            document.body.classList.add('fi-panel-launcher-lock')
            this.$nextTick(() => this.$refs.closeBtn?.focus())
        },
        closeLauncher() {
            this.open = false
            document.body.classList.remove('fi-panel-launcher-lock')
            this.$refs.waffle?.focus()
        },
    }"
    x-on:keydown.escape.window="if (open) closeLauncher()"
>
    <button
        type="button"
        class="fi-panel-launcher-waffle"
        x-ref="waffle"
        x-bind:aria-expanded="open.toString()"
        aria-controls="fi-panel-launcher-overlay"
        aria-label="{{ __('filament-panel-launcher::launcher.open') }}"
        x-on:click="openLauncher()"
    >
        {{
            \Filament\Support\generate_icon_html(
                Heroicon::OutlinedSquares2x2,
                attributes: (new \Illuminate\View\ComponentAttributeBag)->class(['fi-panel-launcher-waffle-icon']),
            )
        }}
    </button>

    <div
        id="fi-panel-launcher-overlay"
        class="fi-panel-launcher-overlay"
        role="dialog"
        aria-modal="true"
        aria-label="{{ __('filament-panel-launcher::launcher.applications') }}"
        x-show="open"
        x-cloak
        x-transition.opacity.duration.150ms
        style="display: none"
    >
        <div class="fi-panel-launcher-header">
            <h2 class="fi-panel-launcher-title">{{ __('filament-panel-launcher::launcher.applications') }}</h2>
            <button
                type="button"
                class="fi-panel-launcher-close"
                x-ref="closeBtn"
                aria-label="{{ __('filament-panel-launcher::launcher.close') }}"
                x-on:click="closeLauncher()"
            >
                {{
                    \Filament\Support\generate_icon_html(
                        Heroicon::OutlinedXMark,
                        attributes: (new \Illuminate\View\ComponentAttributeBag)->class(['w-5', 'h-5']),
                    )
                }}
            </button>
        </div>

        <div class="fi-panel-launcher-body">
            @if ($panels->isEmpty())
                <p class="fi-panel-launcher-empty">{{ __('filament-panel-launcher::launcher.empty') }}</p>
            @else
                <ul class="fi-panel-launcher-grid">
                    @foreach ($panels as $panel)
                        <li>
                            <x-panel-launcher::tile :panel="$panel" />
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>
</div>
