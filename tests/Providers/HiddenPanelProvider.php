<?php

declare(strict_types=1);

namespace Coolsam\PanelLauncher\Tests\Providers;

use Coolsam\PanelLauncher\PanelLauncherOptions;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;

class HiddenPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->id('secret')
            ->path('secret')
            ->login()
            ->launcher(fn (PanelLauncherOptions $launcher) => $launcher
                ->hidden()
            )
            ->pages([
                Dashboard::class,
            ]);
    }
}
