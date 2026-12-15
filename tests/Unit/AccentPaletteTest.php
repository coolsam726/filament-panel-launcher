<?php

declare(strict_types=1);

namespace Coolsam\PanelLauncher\Tests\Unit;

use Coolsam\PanelLauncher\PanelLauncherOptions;
use Coolsam\PanelLauncher\Support\AccentPalette;
use Coolsam\PanelLauncher\Support\PanelLauncherRegistry;
use Coolsam\PanelLauncher\Tests\TestCase;
use Filament\Facades\Filament;
use Filament\Support\Colors\Color;
use Filament\Support\Colors\ColorManager;

enum PlainColorEnum
{
    case Coral;
}

enum BackedColorEnum: string
{
    case Mint = '#10b981';
}

final class AccentPaletteTest extends TestCase
{
    public function test_resolves_registry_override_and_map(): void
    {
        $panel = Filament::getPanel('admin');
        $registry = app(PanelLauncherRegistry::class);
        $registry->register($panel, PanelLauncherOptions::make()->accent('#abcdef'));

        $this->assertSame('#abcdef', (new AccentPalette([], $registry))->resolve($panel));

        $fresh = new PanelLauncherRegistry;
        $this->assertSame(
            '#112233',
            (new AccentPalette(['admin' => '#112233'], $fresh))->resolve($panel),
        );
    }

    public function test_normalizes_color_inputs(): void
    {
        $palette = new AccentPalette;

        $this->assertSame('#10b981', $palette->normalize(BackedColorEnum::Mint));
        $this->assertSame('Coral', $palette->normalize(PlainColorEnum::Coral));
        $this->assertSame(AccentPalette::DEFAULTS[0], $palette->normalize(''));
        $rose = $palette->normalize(Color::Rose);
        $this->assertNotSame('', $rose);
        $this->assertSame($rose, $palette->normalize('Rose')); // Color::Rose constant name
        $this->assertSame('oklch(0.5 0.1 20)', $palette->normalize('oklch(0.5 0.1 20)'));
        $this->assertSame('rgb(1,2,3)', $palette->normalize('rgb(1,2,3)'));
        $this->assertSame('#aabbcc', $palette->normalize([500 => '#aabbcc']));
        $this->assertSame('#ddeeff', $palette->normalize(['500' => '#ddeeff']));
        $this->assertSame('#111111', $palette->normalize([0 => '#111111']));
        $this->assertSame(AccentPalette::DEFAULTS[0], $palette->normalize([500 => 123]));
        $this->assertSame(AccentPalette::DEFAULTS[0], $palette->normalize(99));
        $this->assertSame(AccentPalette::DEFAULTS[0], $palette->normalize([]));
    }

    public function test_falls_back_to_panel_primary_then_filament_default_primary(): void
    {
        $admin = Filament::getPanel('admin');
        $palette = new AccentPalette([], new PanelLauncherRegistry);

        // Admin test panel configures Color::Amber as primary.
        $this->assertSame(
            $palette->normalize(Color::Amber),
            $palette->resolve($admin),
        );

        // Secret panel has no colors() / launcher accent → Filament default primary.
        $secret = Filament::getPanel('secret');
        $this->assertSame(
            $palette->normalize(ColorManager::DEFAULT_COLORS['primary']),
            $palette->resolve($secret),
        );
    }

    public function test_empty_string_launcher_accent_falls_through_to_primary(): void
    {
        $panel = Filament::getPanel('admin');
        $registry = new PanelLauncherRegistry;
        $registry->register($panel, PanelLauncherOptions::make()->accent(''));

        $palette = new AccentPalette([], $registry);

        $this->assertSame(
            $palette->normalize(Color::Amber),
            $palette->resolve($panel),
        );
    }
}
