<?php

declare(strict_types=1);

namespace Coolsam\PanelLauncher\Tests\Unit;

use Coolsam\PanelLauncher\Data\LauncherPanel;
use Coolsam\PanelLauncher\Enums\IconKind;
use Coolsam\PanelLauncher\Support\DefaultAppIcon;
use Coolsam\PanelLauncher\Support\PanelLauncherRegistry;
use Coolsam\PanelLauncher\Tests\TestCase;
use Filament\Facades\Filament;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\HtmlString;
use ReflectionMethod;

final class DefaultAppIconAndDataTest extends TestCase
{
    public function test_default_app_icon_html_and_fallback(): void
    {
        $html = DefaultAppIcon::html();
        $this->assertInstanceOf(HtmlString::class, $html);
        $this->assertStringContainsString('<svg', $html->toHtml());

        $method = new ReflectionMethod(DefaultAppIcon::class, 'fallbackSvg');
        $method->setAccessible(true);
        $this->assertStringContainsString('viewBox="0 0 64 64"', $method->invoke(null));
    }

    public function test_launcher_panel_to_array_variants(): void
    {
        $html = new LauncherPanel(
            id: 'a',
            label: 'A',
            url: '/a',
            icon: new HtmlString('<svg></svg>'),
            iconKind: IconKind::Html,
            accent: '#000',
            isCurrent: true,
        );
        $this->assertSame('<svg></svg>', $html->toArray()['icon']);
        $this->assertSame('html', $html->toArray()['iconKind']);
        $this->assertTrue($html->toArray()['isCurrent']);

        $enum = new LauncherPanel(
            id: 'b',
            label: 'B',
            url: null,
            icon: Heroicon::OutlinedHome,
            iconKind: IconKind::Heroicon,
            accent: '#111',
            isCurrent: false,
        );
        $this->assertSame(Heroicon::OutlinedHome->value, $enum->toArray()['icon']);

        $string = new LauncherPanel(
            id: 'c',
            label: 'C',
            url: '/c',
            icon: 'heroicon-o-star',
            iconKind: IconKind::Heroicon,
            accent: '#222',
            isCurrent: false,
        );
        $this->assertSame('heroicon-o-star', $string->toArray()['icon']);
    }

    public function test_registry_has_and_get(): void
    {
        $registry = new PanelLauncherRegistry;
        $panel = Filament::getPanel('admin');

        $this->assertFalse($registry->has($panel));
        $this->assertNull($registry->get($panel));
    }
}
