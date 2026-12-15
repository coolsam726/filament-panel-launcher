<?php

declare(strict_types=1);

namespace Coolsam\PanelLauncher;

use Filament\Contracts\Plugin;
use Filament\Panel;
use Filament\Support\Facades\FilamentView;
use Illuminate\Support\Facades\Blade;

class PanelLauncherPlugin implements Plugin
{
    public const ID = 'panel-launcher';

    protected ?PanelLauncher $launcher = null;

    protected static bool $hookRegistered = false;

    public static function make(): static
    {
        return app(static::class);
    }

    /**
     * @internal Reset render-hook registration between tests.
     */
    public static function flushRegisteredHook(): void
    {
        static::$hookRegistered = false;
    }

    public function getId(): string
    {
        return self::ID;
    }

    /**
     * @param  array<string, mixed>|\Closure  $icons
     */
    public function icons(array|\Closure $icons): static
    {
        $this->launcher()->icons($icons);

        return $this;
    }

    /**
     * @param  array<string, mixed>|\Closure  $accents
     */
    public function accents(array|\Closure $accents): static
    {
        $this->launcher()->accents($accents);

        return $this;
    }

    /**
     * @param  array<string, string>|\Closure  $labels
     */
    public function labels(array|\Closure $labels): static
    {
        $this->launcher()->labels($labels);

        return $this;
    }

    /**
     * @param  list<string>|\Closure  $exclude
     */
    public function exclude(array|\Closure $exclude): static
    {
        $this->launcher()->exclude($exclude);

        return $this;
    }

    /**
     * @param  list<string>|\Closure  $sort
     */
    public function sort(array|\Closure $sort): static
    {
        $this->launcher()->sort($sort);

        return $this;
    }

    public function renderHook(string $hook): static
    {
        $this->launcher()->renderHook($hook);

        return $this;
    }

    public function launcher(): PanelLauncher
    {
        return $this->launcher ??= PanelLauncher::make();
    }

    public function register(Panel $panel): void
    {
        //
    }

    public function boot(Panel $panel): void
    {
        // Stock Filament topbar renders TOPBAR_START with no scopes, so a
        // panel-id scope never matches. Register once globally; the Livewire
        // component resolves the current panel itself.
        if (static::$hookRegistered) {
            return;
        }

        static::$hookRegistered = true;

        FilamentView::registerRenderHook(
            $this->launcher()->getRenderHook(),
            fn (): string => Blade::render('@livewire(\'coolsam.panel-launcher\')'),
        );
    }
}
