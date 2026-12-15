<?php

declare(strict_types=1);

namespace Coolsam\PanelLauncher\Tests\Unit;

use Coolsam\PanelLauncher\Enums\IconKind;
use Coolsam\PanelLauncher\PanelLauncherOptions;
use Coolsam\PanelLauncher\Support\IconResolver;
use Coolsam\PanelLauncher\Support\PanelLauncherRegistry;
use Coolsam\PanelLauncher\Tests\TestCase;
use Filament\Facades\Filament;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\HtmlString;

enum PlainIconEnum
{
    case Widgets;
}

final class IconResolverTest extends TestCase
{
    public function test_resolves_registry_override_heroicon_enum(): void
    {
        $panel = Filament::getPanel('admin');
        $registry = app(PanelLauncherRegistry::class);
        $registry->register($panel, PanelLauncherOptions::make()->icon(Heroicon::OutlinedUsers));

        [$icon, $kind] = (new IconResolver([], $registry))->resolve($panel);

        $this->assertSame(Heroicon::OutlinedUsers, $icon);
        $this->assertSame(IconKind::Heroicon, $kind);
    }

    public function test_resolves_map_override_and_brand_logo_paths(): void
    {
        $panel = Filament::getPanel('admin');

        [$icon, $kind] = (new IconResolver(['admin' => 'https://cdn.example/a.png']))->resolve($panel);
        $this->assertSame('https://cdn.example/a.png', $icon);
        $this->assertSame(IconKind::Image, $kind);

        [$icon, $kind] = (new IconResolver(['admin' => '/absolute.svg']))->resolve($panel);
        $this->assertSame(IconKind::Image, $kind);

        [$icon, $kind] = (new IconResolver(['admin' => 'data:image/svg+xml,abc']))->resolve($panel);
        $this->assertSame(IconKind::Image, $kind);

        [$icon, $kind] = (new IconResolver(['admin' => 'images/logo.png']))->resolve($panel);
        $this->assertSame(IconKind::Image, $kind);

        [$icon, $kind] = (new IconResolver(['admin' => 'heroicon-o-home']))->resolve($panel);
        $this->assertSame('heroicon-o-home', $icon);
        $this->assertSame(IconKind::Heroicon, $kind);

        [$icon, $kind] = (new IconResolver(['admin' => '<svg></svg>']))->resolve($panel);
        $this->assertSame(IconKind::Html, $kind);

        [$icon, $kind] = (new IconResolver(['admin' => new HtmlString('<i></i>')]))->resolve($panel);
        $this->assertSame(IconKind::Html, $kind);

        [$icon, $kind] = (new IconResolver(['admin' => PlainIconEnum::Widgets]))->resolve($panel);
        $this->assertSame('Widgets', $icon);
        $this->assertSame(IconKind::Heroicon, $kind);

        [$icon, $kind] = (new IconResolver(['admin' => '']))->resolve($panel);
        $this->assertSame(IconKind::Html, $kind);

        [$icon, $kind] = (new IconResolver(['admin' => 123]))->resolve($panel);
        $this->assertSame(IconKind::Html, $kind);
    }

    public function test_falls_back_to_brand_logo_then_default_html(): void
    {
        $app = Filament::getPanel('app');
        [$icon, $kind] = (new IconResolver)->resolve($app);
        $this->assertSame('/images/app-logo.svg', $icon);
        $this->assertSame(IconKind::Image, $kind);

        $admin = Filament::getPanel('admin');
        // Clear registry icon from provider by using a fresh registry.
        [$icon, $kind] = (new IconResolver([], new PanelLauncherRegistry))->resolve($admin);
        $this->assertSame(IconKind::Html, $kind);
        $this->assertStringContainsString('<svg', (string) $icon->toHtml());
    }
}
