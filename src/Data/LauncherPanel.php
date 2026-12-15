<?php

declare(strict_types=1);

namespace Coolsam\PanelLauncher\Data;

use BackedEnum;
use Coolsam\PanelLauncher\Enums\IconKind;
use Illuminate\Contracts\Support\Htmlable;

readonly class LauncherPanel
{
    public function __construct(
        public string $id,
        public string $label,
        public ?string $url,
        public string | Htmlable | BackedEnum $icon,
        public IconKind $iconKind,
        public string $accent,
        public bool $isCurrent,
    ) {}

    /**
     * @return array{
     *     id: string,
     *     label: string,
     *     url: string|null,
     *     icon: string,
     *     iconKind: string,
     *     accent: string,
     *     isCurrent: bool,
     * }
     */
    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'label' => $this->label,
            'url' => $this->url,
            'icon' => match (true) {
                $this->icon instanceof Htmlable => $this->icon->toHtml(),
                $this->icon instanceof BackedEnum => (string) $this->icon->value,
                default => (string) $this->icon,
            },
            'iconKind' => $this->iconKind->value,
            'accent' => $this->accent,
            'isCurrent' => $this->isCurrent,
        ];
    }
}
