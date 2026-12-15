<?php

declare(strict_types=1);

namespace Coolsam\PanelLauncher\Tests\Unit;

use Coolsam\PanelLauncher\Enums\IconKind;
use Coolsam\PanelLauncher\Livewire\Launcher;
use Coolsam\PanelLauncher\PanelLauncher;
use Coolsam\PanelLauncher\PanelLauncherPlugin;
use Coolsam\PanelLauncher\Support\DefaultAppIcon;
use Coolsam\PanelLauncher\Support\IconResolver;
use Coolsam\PanelLauncher\Support\PanelLauncherRegistry;
use Coolsam\PanelLauncher\Tests\TestCase;
use Filament\Facades\Filament;
use Filament\Panel;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\HtmlString;
use ReflectionMethod;

final class CoverageGapsTest extends TestCase
{
    public function test_icon_resolver_htmlable_brand_logo(): void
    {
        $panel = Panel::make()
            ->id('html-brand')
            ->path('html-brand')
            ->brandLogo(new HtmlString('<svg id="brand"></svg>'));

        [$icon, $kind] = (new IconResolver([], new PanelLauncherRegistry))->resolve($panel);

        $this->assertSame(IconKind::Html, $kind);
        $this->assertInstanceOf(HtmlString::class, $icon);
        $this->assertStringContainsString('brand', $icon->toHtml());
    }

    public function test_default_app_icon_when_svg_missing(): void
    {
        $path = dirname(__DIR__, 2).'/resources/svg/default-app-icon.svg';
        $backup = $path.'.bak-test';

        $this->assertTrue(rename($path, $backup));

        try {
            $html = DefaultAppIcon::html()->toHtml();
            $this->assertStringContainsString('#714B67', $html);
        } finally {
            rename($backup, $path);
        }
    }

    public function test_waffle_svg_when_file_missing(): void
    {
        $path = dirname(__DIR__, 2).'/resources/svg/waffle.svg';
        $backup = $path.'.bak-test';

        $this->assertTrue(rename($path, $backup));

        try {
            $method = new ReflectionMethod(Launcher::class, 'waffleSvg');
            $method->setAccessible(true);
            $this->assertSame('', $method->invoke(new Launcher));
        } finally {
            rename($backup, $path);
        }
    }

    public function test_authenticatable_without_can_access_panel_is_allowed(): void
    {
        $user = new class extends Authenticatable
        {
            public $id = 99;

            public function getAuthIdentifier()
            {
                return 99;
            }
        };

        Auth::login($user);
        Filament::setCurrentPanel(Filament::getPanel('admin'));

        $this->assertNotEmpty(PanelLauncher::make()->panels()->all());
    }

    public function test_plugin_make_reuses_configured_launcher(): void
    {
        PanelLauncher::configureUsing(function (PanelLauncher $launcher): void {
            $launcher->exclude(['app']);
        });

        $plugin = PanelLauncherPlugin::make();
        $first = $plugin->launcher();
        $second = $plugin->launcher();

        $this->assertSame($first, $second);
    }

    public function test_empty_config_label_falls_through_to_brand(): void
    {
        $this->actingAsPanelUser();
        Filament::setCurrentPanel(Filament::getPanel('admin'));

        $launcher = PanelLauncher::make()->labels(['admin' => '']);
        $registry = new PanelLauncherRegistry;
        $resolver = $launcher->resolver();

        // Swap registry on a new resolver via PanelLauncher::make after clearing registry labels.
        $method = new ReflectionMethod($resolver, 'labelFor');
        $method->setAccessible(true);

        $label = $method->invoke($resolver, Filament::getPanel('admin'), $registry);
        $this->assertSame('Admin', $label);
    }
}
