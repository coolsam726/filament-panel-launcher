<?php

declare(strict_types=1);

namespace Coolsam\PanelLauncher\Tests\Providers;

use Coolsam\PanelLauncher\PanelLauncherOptions;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Support\Icons\Heroicon;

class AppPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->id('app')
            ->path('app')
            ->login()
            ->brandName('App')
            ->colors([
                'primary' => Color::Sky,
            ])
            ->brandLogo('/images/app-logo.svg')
            ->launcher(fn (PanelLauncherOptions $launcher) => $launcher
                ->icon(Heroicon::OutlinedHome)
                ->accent('#0ea5e9')
                ->label('Application')
                ->sort(20)
            )
            ->pages([
                Dashboard::class,
            ]);
    }
}
