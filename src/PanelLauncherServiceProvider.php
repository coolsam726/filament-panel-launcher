<?php

declare(strict_types=1);

namespace Coolsam\PanelLauncher;

use Coolsam\PanelLauncher\Livewire\Launcher;
use Coolsam\PanelLauncher\Mixins\PanelMixin;
use Coolsam\PanelLauncher\Support\PanelLauncherRegistry;
use Filament\Panel;
use Filament\Support\Assets\Css;
use Filament\Support\Facades\FilamentAsset;
use Livewire\Livewire;
use Spatie\LaravelPackageTools\Package;
use Spatie\LaravelPackageTools\PackageServiceProvider;

class PanelLauncherServiceProvider extends PackageServiceProvider
{
    public static string $name = 'filament-panel-launcher';

    public static string $viewNamespace = 'panel-launcher';

    protected static bool $mixinRegistered = false;

    /**
     * @internal Reset Panel::mixin registration between tests.
     */
    public static function flushMixinRegistration(): void
    {
        static::$mixinRegistered = false;
    }

    public function configurePackage(Package $package): void
    {
        $package
            ->name(static::$name)
            ->hasConfigFile()
            ->hasViews(static::$viewNamespace)
            ->hasTranslations();
    }

    public function packageRegistered(): void
    {
        $this->app->singleton(PanelLauncher::class);
        $this->app->singleton(PanelLauncherRegistry::class);

        // Mixins must be available before Filament boots routes and resolves panels.
        if (! static::$mixinRegistered) {
            Panel::mixin(new PanelMixin);
            static::$mixinRegistered = true;
        }
    }

    public function packageBooted(): void
    {
        FilamentAsset::register(
            [
                Css::make('panel-launcher', __DIR__.'/../resources/css/panel-launcher.css'),
            ],
            'coolsam/filament-panel-launcher',
        );

        if (class_exists(Livewire::class) && $this->app->bound('livewire')) {
            Livewire::component('coolsam.panel-launcher', Launcher::class);
        }

        if (config('filament-panel-launcher.auto_register', true)) {
            Panel::configureUsing(function (Panel $panel): void {
                $exclude = (array) config('filament-panel-launcher.exclude', []);

                if (in_array($panel->getId(), $exclude, true)) {
                    return;
                }

                if ($panel->hasPlugin(PanelLauncherPlugin::ID)) {
                    return;
                }

                $panel->plugin(PanelLauncherPlugin::make());
            });
        }
    }
}
