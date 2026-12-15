<?php

declare(strict_types=1);

namespace Coolsam\PanelLauncher\Support;

use BackedEnum;
use Filament\Panel;
use Filament\Support\Colors\Color;
use UnitEnum;

final class AccentPalette
{
    /**
     * @var list<string>
     */
    public const DEFAULTS = [
        '#f59e0b',
        '#0ea5e9',
        '#8b5cf6',
        '#10b981',
        '#f43f5e',
        '#f97316',
        '#14b8a6',
        '#6366f1',
    ];

    public function __construct(
        /** @var array<string, mixed> */
        protected array $overrides = [],
        protected ?PanelLauncherRegistry $registry = null,
    ) {}

    public function resolve(Panel $panel): string
    {
        $options = $this->registry?->get($panel);

        if ($options?->hasAccent()) {
            return $this->normalize($options->getAccent());
        }

        $id = $panel->getId();

        if (array_key_exists($id, $this->overrides)) {
            return $this->normalize($this->overrides[$id]);
        }

        $primary = $panel->getColors()['primary'] ?? null;

        if ($primary !== null) {
            return $this->normalize($primary);
        }

        return self::DEFAULTS[abs(crc32($id)) % count(self::DEFAULTS)];
    }

    public function normalize(mixed $color): string
    {
        if ($color instanceof BackedEnum) {
            $color = $color->value;
        } elseif ($color instanceof UnitEnum) {
            $color = $color->name;
        }

        if (is_string($color)) {
            $trimmed = trim($color);

            if ($trimmed === '') {
                return self::DEFAULTS[0];
            }

            if ($trimmed[0] !== '#' && ! str_contains($trimmed, '(') && ! str_starts_with($trimmed, 'rgb')) {
                $constant = Color::class.'::'.$trimmed;

                if (defined($constant)) {
                    return $this->normalize(constant($constant));
                }
            }

            return $trimmed;
        }

        if (is_array($color)) {
            $shade = $color[500] ?? $color['500'] ?? reset($color);

            return is_string($shade) ? $shade : self::DEFAULTS[0];
        }

        return self::DEFAULTS[0];
    }
}
