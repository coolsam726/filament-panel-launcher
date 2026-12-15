<?php

declare(strict_types=1);

namespace Coolsam\PanelLauncher\Mixins;

use Closure;
use Coolsam\PanelLauncher\PanelLauncherOptions;
use Coolsam\PanelLauncher\Support\PanelLauncherRegistry;
use Filament\Panel;

/** @mixin Panel */
class PanelMixin
{
    /**
     * Register launcher tile metadata for this panel (icon, accent, label, sort, visibility).
     *
     * @return Closure(Closure(PanelLauncherOptions): mixed|PanelLauncherOptions): Panel
     *
     * @return-closure-this Panel
     */
    public function launcher(): Closure
    {
        return function (Closure | PanelLauncherOptions $configure): Panel {
            /** @var Panel $this */
            $options = $configure instanceof PanelLauncherOptions
                ? $configure
                : tap(PanelLauncherOptions::make(), $configure);

            app(PanelLauncherRegistry::class)->register($this, $options);

            return $this;
        };
    }
}
