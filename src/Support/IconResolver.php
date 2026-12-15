<?php

declare(strict_types=1);

namespace Coolsam\PanelLauncher\Support;

use BackedEnum;
use Coolsam\PanelLauncher\Enums\IconKind;
use Filament\Panel;
use Illuminate\Contracts\Support\Htmlable;
use UnitEnum;

final class IconResolver
{
    public function __construct(
        /** @var array<string, mixed> */
        protected array $overrides = [],
    ) {}

    /**
     * @return array{0: string|Htmlable, 1: IconKind}
     */
    public function resolve(Panel $panel): array
    {
        $id = $panel->getId();

        if (array_key_exists($id, $this->overrides)) {
            return $this->classify($this->overrides[$id]);
        }

        $brandLogo = $panel->getBrandLogo();

        if (is_string($brandLogo) && $brandLogo !== '') {
            return [$brandLogo, IconKind::Image];
        }

        if ($brandLogo instanceof Htmlable) {
            return [$brandLogo, IconKind::Html];
        }

        return [DefaultAppIcon::html(), IconKind::Html];
    }

    /**
     * @return array{0: string|Htmlable, 1: IconKind}
     */
    protected function classify(mixed $icon): array
    {
        if ($icon instanceof Htmlable) {
            return [$icon, IconKind::Html];
        }

        if ($icon instanceof BackedEnum) {
            return [(string) $icon->value, IconKind::Heroicon];
        }

        if ($icon instanceof UnitEnum) {
            return [$icon->name, IconKind::Heroicon];
        }

        if (! is_string($icon)) {
            return [DefaultAppIcon::html(), IconKind::Html];
        }

        $value = trim($icon);

        if ($value === '') {
            return [DefaultAppIcon::html(), IconKind::Html];
        }

        if (
            str_starts_with($value, 'http://')
            || str_starts_with($value, 'https://')
            || str_starts_with($value, '/')
            || str_starts_with($value, 'data:')
            || str_contains($value, '.')
        ) {
            // Paths/URLs/files — treat as images (e.g. images/hr.svg)
            // Exclude heroicon-* names which contain no slash/dot typically
            if (! str_starts_with($value, 'heroicon-')) {
                return [$value, IconKind::Image];
            }
        }

        if (str_starts_with($value, '<')) {
            return [$value, IconKind::Html];
        }

        return [$value, IconKind::Heroicon];
    }
}
