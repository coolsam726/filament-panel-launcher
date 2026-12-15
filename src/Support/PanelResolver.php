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
        protected ?PanelLauncherRegistry $registry = null,
    ) {}

    /**
     * @return Collection<int, LauncherPanel>
     */
    public function panels(): Collection
    {
        $currentId = Filament::getCurrentOrDefaultPanel()?->getId();
        $registry = $this->registry ?? app(PanelLauncherRegistry::class);

        $items = collect(Filament::getPanels())
            ->filter(function (Panel $panel) use ($registry): bool {
                if (in_array($panel->getId(), $this->exclude, true)) {
                    return false;
                }

                if ($registry->get($panel)?->isHidden()) {
                    return false;
                }

                return $this->canAccess($panel);
            })
            ->map(function (Panel $panel) use ($currentId, $registry): LauncherPanel {
                [$icon, $kind] = $this->icons->resolve($panel);

                return new LauncherPanel(
                    id: $panel->getId(),
                    label: $this->labelFor($panel, $registry),
                    url: $panel->getUrl(),
                    icon: $icon,
                    iconKind: $kind,
                    accent: $this->accents->resolve($panel),
                    isCurrent: $panel->getId() === $currentId,
                );
            })
            ->values();

        return $this->sortPanels($items, $registry);
    }

    /**
     * @param  Collection<int, LauncherPanel>  $items
     * @return Collection<int, LauncherPanel>
     */
    protected function sortPanels(Collection $items, PanelLauncherRegistry $registry): Collection
    {
        $panelsById = collect(Filament::getPanels());
        $globalOrder = array_flip($this->sort);

        return $items->sortBy(function (LauncherPanel $item) use ($registry, $panelsById, $globalOrder): array {
            /** @var Panel|null $panel */
            $panel = $panelsById->get($item->id);
            $options = $panel ? $registry->get($panel) : null;

            if ($options?->hasSort()) {
                return [0, $options->getSort()];
            }

            if (isset($globalOrder[$item->id])) {
                return [1, $globalOrder[$item->id]];
            }

            return [2, 1000 + abs(crc32($item->id))];
        })->values();
    }

    protected function labelFor(Panel $panel, PanelLauncherRegistry $registry): string
    {
        $options = $registry->get($panel);

        if ($options?->hasLabel()) {
            return (string) $options->getLabel();
        }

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
