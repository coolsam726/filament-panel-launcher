<?php

declare(strict_types=1);

namespace Coolsam\PanelLauncher\Tests\Providers;

use Coolsam\PanelLauncher\PanelLauncherOptions;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Support\Icons\Heroicon;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->login()
            ->brandName('Admin')
            ->colors([
                'primary' => Color::Amber,
            ])
            ->launcher(fn (PanelLauncherOptions $launcher) => $launcher
                ->icon(Heroicon::OutlinedCog6Tooth)
                ->accent(Color::Amber)
                ->sort(10)
            )
            ->pages([
                Dashboard::class,
            ]);
    }
}
