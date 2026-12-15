<?php

declare(strict_types=1);

namespace Coolsam\PanelLauncher\Support;

use Coolsam\PanelLauncher\PanelLauncherOptions;
use Filament\Panel;
use WeakMap;

final class PanelLauncherRegistry
{
    /** @var WeakMap<Panel, PanelLauncherOptions> */
    private WeakMap $options;

    public function __construct()
    {
        $this->options = new WeakMap;
    }

    public function register(Panel $panel, PanelLauncherOptions $options): void
    {
        $this->options[$panel] = $options;
    }

    public function get(Panel $panel): ?PanelLauncherOptions
    {
        return $this->options[$panel] ?? null;
    }

    public function has(Panel $panel): bool
    {
        return isset($this->options[$panel]);
    }
}
