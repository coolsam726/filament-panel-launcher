<?php

declare(strict_types=1);

namespace Coolsam\PanelLauncher;

use Closure;
use Coolsam\PanelLauncher\Data\LauncherPanel;
use Coolsam\PanelLauncher\Support\AccentPalette;
use Coolsam\PanelLauncher\Support\IconResolver;
use Coolsam\PanelLauncher\Support\PanelLauncherRegistry;
use Coolsam\PanelLauncher\Support\PanelResolver;
use Filament\Support\Concerns\EvaluatesClosures;
use Illuminate\Support\Collection;

class PanelLauncher
{
    use EvaluatesClosures;

    protected static ?Closure $configureUsing = null;

    /** @var array<string, mixed>|Closure|null */
    protected array | Closure | null $icons = null;

    /** @var array<string, mixed>|Closure|null */
    protected array | Closure | null $accents = null;

    /** @var array<string, string>|Closure|null */
    protected array | Closure | null $labels = null;

    /** @var list<string>|Closure|null */
    protected array | Closure | null $exclude = null;

    /** @var list<string>|Closure|null */
    protected array | Closure | null $sort = null;

    protected ?string $renderHook = null;

    public static function configureUsing(Closure $callback): void
    {
        static::$configureUsing = $callback;
    }

    public static function make(): static
    {
        $instance = app(static::class);

        if (static::$configureUsing instanceof Closure) {
            (static::$configureUsing)($instance);
        }

        return $instance;
    }

    /**
     * @param  array<string, mixed>|Closure  $icons
     */
    public function icons(array | Closure $icons): static
    {
        $this->icons = $icons;

        return $this;
    }

    /**
     * @param  array<string, mixed>|Closure  $accents
     */
    public function accents(array | Closure $accents): static
    {
        $this->accents = $accents;

        return $this;
    }

    /**
     * @param  array<string, string>|Closure  $labels
     */
    public function labels(array | Closure $labels): static
    {
        $this->labels = $labels;

        return $this;
    }

    /**
     * @param  list<string>|Closure  $exclude
     */
    public function exclude(array | Closure $exclude): static
    {
        $this->exclude = $exclude;

        return $this;
    }

    /**
     * @param  list<string>|Closure  $sort
     */
    public function sort(array | Closure $sort): static
    {
        $this->sort = $sort;

        return $this;
    }

    public function renderHook(string $hook): static
    {
        $this->renderHook = $hook;

        return $this;
    }

    public function getRenderHook(): string
    {
        return $this->renderHook
            ?? (string) config('filament-panel-launcher.render_hook');
    }

    /**
     * @return Collection<int, LauncherPanel>
     */
    public function panels(): Collection
    {
        return $this->resolver()->panels();
    }

    public function resolver(): PanelResolver
    {
        $icons = array_merge(
            (array) config('filament-panel-launcher.icons', []),
            (array) $this->evaluate($this->icons ?? []),
        );

        $accents = array_merge(
            (array) config('filament-panel-launcher.accents', []),
            (array) $this->evaluate($this->accents ?? []),
        );

        $labels = array_merge(
            (array) config('filament-panel-launcher.labels', []),
            (array) $this->evaluate($this->labels ?? []),
        );

        $exclude = array_values(array_unique(array_merge(
            (array) config('filament-panel-launcher.exclude', []),
            (array) $this->evaluate($this->exclude ?? []),
        )));

        $sort = (array) $this->evaluate($this->sort ?? config('filament-panel-launcher.sort', []));

        $registry = app(PanelLauncherRegistry::class);

        return new PanelResolver(
            icons: new IconResolver($icons, $registry),
            accents: new AccentPalette($accents, $registry),
            exclude: $exclude,
            labels: $labels,
            sort: array_values($sort),
            registry: $registry,
        );
    }
}
