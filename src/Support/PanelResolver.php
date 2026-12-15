<?php

declare(strict_types=1);

namespace Coolsam\PanelLauncher\Support;

use Coolsam\PanelLauncher\Data\LauncherPanel;
use Filament\Facades\Filament;
use Filament\Panel;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

final class PanelResolver
{
    public function __construct(
        protected IconResolver $icons,
        protected AccentPalette $accents,
        /** @var list<string> */
        protected array $exclude = [],
        /** @var array<string, string> */
        protected array $labels = [],
        /** @var list<string> */
        protected array $sort = [],
    ) {}

    /**
     * @return Collection<int, LauncherPanel>
     */
    public function panels(): Collection
    {
        $currentId = Filament::getCurrentOrDefaultPanel()?->getId();

        $items = collect(Filament::getPanels())
            ->filter(fn (Panel $panel): bool => ! in_array($panel->getId(), $this->exclude, true))
            ->filter(fn (Panel $panel): bool => $this->canAccess($panel))
            ->map(function (Panel $panel) use ($currentId): LauncherPanel {
                [$icon, $kind] = $this->icons->resolve($panel);

                return new LauncherPanel(
                    id: $panel->getId(),
                    label: $this->labelFor($panel),
                    url: $panel->getUrl(),
                    icon: $icon,
                    iconKind: $kind,
                    accent: $this->accents->resolve($panel),
                    isCurrent: $panel->getId() === $currentId,
                );
            })
            ->values();

        if ($this->sort === []) {
            return $items;
        }

        $order = array_flip($this->sort);

        return $items->sortBy(function (LauncherPanel $panel) use ($order): int {
            return $order[$panel->id] ?? (1000 + abs(crc32($panel->id)));
        })->values();
    }

    protected function labelFor(Panel $panel): string
    {
        $id = $panel->getId();

        if (isset($this->labels[$id]) && $this->labels[$id] !== '') {
            return $this->labels[$id];
        }

        $brand = $panel->getBrandName();

        if (is_string($brand) && trim(strip_tags($brand)) !== '') {
            return trim(strip_tags($brand));
        }

        return Str::headline(str_replace(['-', '_'], ' ', $id));
    }

    protected function canAccess(Panel $panel): bool
    {
        $user = Filament::auth()->user();

        if ($user === null) {
            return false;
        }

        if (method_exists($user, 'canAccessPanel')) {
            return (bool) $user->canAccessPanel($panel);
        }

        return true;
    }
}
