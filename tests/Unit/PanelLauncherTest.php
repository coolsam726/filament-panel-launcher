<?php

declare(strict_types=1);

namespace Coolsam\PanelLauncher\Tests\Unit;

use Coolsam\PanelLauncher\Facades\PanelLauncher as PanelLauncherFacade;
use Coolsam\PanelLauncher\PanelLauncher;
use Coolsam\PanelLauncher\Tests\TestCase;
use Filament\View\PanelsRenderHook;

final class PanelLauncherTest extends TestCase
{
    public function test_configure_using_and_fluent_setters(): void
    {
        PanelLauncher::configureUsing(function (PanelLauncher $launcher): void {
            $launcher
                ->icons(['admin' => 'heroicon-o-cog-6-tooth'])
                ->accents(fn (): array => ['admin' => '#f59e0b'])
                ->labels(['admin' => 'Control'])
                ->exclude(['secret'])
                ->sort(fn (): array => ['admin', 'app'])
                ->renderHook(PanelsRenderHook::TOPBAR_END)
                ->background('/bg.svg')
                ->darkBackground('https://cdn.example/dark.svg');
        });

        $launcher = PanelLauncher::make();

        $this->assertSame(PanelsRenderHook::TOPBAR_END, $launcher->getRenderHook());
        $this->assertSame('url(/bg.svg)', $launcher->getBackgroundUrl());
        $this->assertSame('url(https://cdn.example/dark.svg)', $launcher->getDarkBackgroundUrl());
        $this->assertSame(PanelLauncher::class, PanelLauncherFacade::getFacadeRoot()::class);
    }

    public function test_background_url_variants_and_packaged_defaults(): void
    {
        $launcher = PanelLauncher::make();

        $this->assertStringStartsWith('url(data:image/svg+xml;base64,', $launcher->getBackgroundUrl());
        $this->assertStringStartsWith('url(data:image/svg+xml;base64,', $launcher->getDarkBackgroundUrl());

        $launcher->background('data:image/svg+xml,abc');
        $this->assertSame('url(data:image/svg+xml,abc)', $launcher->getBackgroundUrl());

        $launcher->background('http://example.test/a.png');
        $this->assertSame('url(http://example.test/a.png)', $launcher->getBackgroundUrl());

        $launcher->background('url(/already.css)');
        $this->assertSame('url(/already.css)', $launcher->getBackgroundUrl());

        $launcher->background('images/apps-bg.svg');
        $this->assertStringContainsString('url(', $launcher->getBackgroundUrl());
        $this->assertStringContainsString('apps-bg.svg', $launcher->getBackgroundUrl());

        $launcher->background('   ');
        $this->assertStringStartsWith('url(data:image/svg+xml;base64,', $launcher->getBackgroundUrl());

        $launcher->background(null)->darkBackground(null);
        config()->set('filament-panel-launcher.background', null);
        config()->set('filament-panel-launcher.background_dark', null);
        $this->assertStringStartsWith('url(data:image/svg+xml;base64,', $launcher->getBackgroundUrl());

        // Missing SVG file → empty data URI body still valid.
        $method = new \ReflectionMethod($launcher, 'svgDataUri');
        $method->setAccessible(true);
        $this->assertSame(
            'data:image/svg+xml;base64,'.base64_encode(''),
            $method->invoke($launcher, '/tmp/definitely-missing-panel-launcher.svg'),
        );
    }

    public function test_render_hook_falls_back_to_config(): void
    {
        config()->set('filament-panel-launcher.render_hook', PanelsRenderHook::USER_MENU_BEFORE);
        $this->assertSame(PanelsRenderHook::USER_MENU_BEFORE, PanelLauncher::make()->getRenderHook());
    }
}
