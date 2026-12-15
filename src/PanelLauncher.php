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

    protected string | Closure | null $background = null;

    protected string | Closure | null $darkBackground = null;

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

    public function background(string | Closure | null $background): static
    {
        $this->background = $background;

        return $this;
    }

    public function darkBackground(string | Closure | null $background): static
    {
        $this->darkBackground = $background;

        return $this;
    }

    public function getRenderHook(): string
    {
        return $this->renderHook
            ?? (string) config('filament-panel-launcher.render_hook');
    }

    /**
     * CSS url() value for the light-mode launcher backdrop (image or SVG).
     */
    public function getBackgroundUrl(): string
    {
        return $this->resolveBackgroundUrl(
            $this->evaluate($this->background) ?? config('filament-panel-launcher.background'),
            dirname(__DIR__) . '/resources/svg/launcher-background.svg',
        );
    }

    /**
     * CSS url() value for the dark-mode launcher backdrop.
     */
    public function getDarkBackgroundUrl(): string
    {
        return $this->resolveBackgroundUrl(
            $this->evaluate($this->darkBackground) ?? config('filament-panel-launcher.background_dark'),
            dirname(__DIR__) . '/resources/svg/launcher-background-dark.svg',
        );
    }

    protected function resolveBackgroundUrl(mixed $value, string $defaultSvgPath): string
    {
        if (is_string($value) && trim($value) !== '') {
            $value = trim($value);

            if (
                str_starts_with($value, 'data:')
                || str_starts_with($value, 'http://')
                || str_starts_with($value, 'https://')
                || str_starts_with($value, '/')
                || str_starts_with($value, 'url(')
            ) {
                return str_starts_with($value, 'url(') ? $value : 'url(' . $value . ')';
            }

            return 'url(' . asset($value) . ')';
        }

        return 'url(' . $this->svgDataUri($defaultSvgPath) . ')';
    }

    protected function svgDataUri(string $path): string
    {
        $svg = is_file($path) ? (string) file_get_contents($path) : '';

        return 'data:image/svg+xml;base64,' . base64_encode($svg);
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
