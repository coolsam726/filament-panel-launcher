<?php

declare(strict_types=1);

namespace Coolsam\PanelLauncher\Support;

use Filament\Panel;
use Filament\Support\Colors\Color;
use UnitEnum;

final class AccentPalette
{
    /**
     * Default Odoo-ish accents (approx. Tailwind 500).
     *
     * @var list<string>
     */
    public const DEFAULTS = [
        '#f59e0b', // amber
        '#0ea5e9', // sky
        '#8b5cf6', // violet
        '#10b981', // emerald
        '#f43f5e', // rose
        '#f97316', // orange
        '#14b8a6', // teal
        '#6366f1', // indigo
    ];

    public function __construct(
        /** @var array<string, mixed> */
        protected array $overrides = [],
    ) {}

    public function resolve(Panel $panel): string
    {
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
        if ($color instanceof UnitEnum) {
            $color = $color->value ?? $color->name;
        }

        if (is_string($color)) {
            $trimmed = trim($color);

            if ($trimmed === '') {
                return self::DEFAULTS[0];
            }

            // Named Filament Color constant via string key, e.g. "Amber"
            if ($trimmed[0] !== '#' && ! str_contains($trimmed, '(') && ! str_starts_with($trimmed, 'rgb')) {
                $constant = Color::class . '::' . $trimmed;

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
