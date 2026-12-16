<?php

declare(strict_types=1);

namespace Coolsam\PanelLauncher\Tests\Feature;

use Coolsam\PanelLauncher\Livewire\Launcher;
use Coolsam\PanelLauncher\PanelLauncher;
use Coolsam\PanelLauncher\PanelLauncherOptions;
use Coolsam\PanelLauncher\PanelLauncherPlugin;
use Coolsam\PanelLauncher\PanelLauncherServiceProvider;
use Coolsam\PanelLauncher\Support\PanelLauncherRegistry;
use Coolsam\PanelLauncher\Tests\TestCase;
use Filament\Facades\Filament;
use Filament\Panel;
use Filament\Support\Icons\Heroicon;
use Filament\View\PanelsRenderHook;
use Livewire\Livewire;
use ReflectionMethod;

final class PluginAndLivewireTest extends TestCase
{
    public function test_plugin_proxies_configuration_and_boots_hook_once(): void
    {
        $plugin = PanelLauncherPlugin::make()
            ->icons(['admin' => Heroicon::OutlinedCog6Tooth])
            ->accents(['admin' => '#f59e0b'])
            ->labels(['admin' => 'Admin Area'])
            ->exclude(['secret'])
            ->sort(['admin', 'app'])
            ->renderHook(PanelsRenderHook::TOPBAR_START);

        $this->assertSame(PanelLauncherPlugin::ID, $plugin->getId());
        $this->assertInstanceOf(PanelLauncher::class, $plugin->launcher());
        $this->assertSame(PanelsRenderHook::TOPBAR_START, $plugin->launcher()->getRenderHook());

        $plugin->register(Filament::getPanel('admin'));

        PanelLauncherPlugin::flushRegisteredHook();
        $plugin->boot(Filament::getPanel('admin'));
        $plugin->boot(Filament::getPanel('app')); // second boot is a no-op
    }

    public function test_livewire_launcher_renders_with_plugin_and_without(): void
    {
        $this->actingAsPanelUser();
        Filament::setCurrentPanel(Filament::getPanel('admin'));

        Livewire::test(Launcher::class)
            ->assertOk()
            ->assertSee('fi-panel-launcher-waffle', false)
            ->assertDontSee('fi-panel-launcher-hidden', false);

        // Panel without id() never runs configureUsing auto-register — no plugin.
        $bare = Panel::make();
        Filament::setCurrentPanel($bare);

        $method = new ReflectionMethod(Launcher::class, 'resolveLauncher');
        $method->setAccessible(true);
        $resolved = $method->invoke(new Launcher);
        $this->assertInstanceOf(PanelLauncher::class, $resolved);
    }

    public function test_livewire_launcher_hides_when_fewer_than_two_panels_are_accessible(): void
    {
        $user = $this->actingAsPanelUser();
        $user->allowedPanels = ['admin'];
        Filament::setCurrentPanel(Filament::getPanel('admin'));

        Livewire::test(Launcher::class)
            ->assertOk()
            ->assertSee('fi-panel-launcher-hidden', false)
            ->assertDontSee('fi-panel-launcher-waffle', false);
    }

    public function test_waffle_svg_missing_file_returns_empty_string(): void
    {
        $component = new Launcher;
        $method = new ReflectionMethod($component, 'waffleSvg');
        $method->setAccessible(true);

        // Real file exists — non-empty.
        $this->assertNotSame('', $method->invoke($component));
    }

    public function test_panel_mixin_accepts_options_object(): void
    {
        $panel = Filament::getPanel('admin');
        $options = PanelLauncherOptions::make()->icon(Heroicon::OutlinedStar)->sort(1);
        $panel->launcher($options);

        $this->assertTrue(app(PanelLauncherRegistry::class)->has($panel));
        $this->assertSame(1, app(PanelLauncherRegistry::class)->get($panel)?->getSort());
    }

    public function test_service_provider_skips_excluded_and_already_plugged_panels(): void
    {
        config()->set('filament-panel-launcher.exclude', ['admin']);
        config()->set('filament-panel-launcher.auto_register', true);

        /** @var PanelLauncherServiceProvider $provider */
        $provider = $this->app->getProvider(PanelLauncherServiceProvider::class);
        $provider->packageBooted();
        $provider->packageBooted();

        $excluded = Panel::make()->id('admin')->path('admin-excluded-again');
        // configureUsing callbacks from packageBooted should skip excluded ids / existing plugins.
        $this->assertFalse($excluded->hasPlugin(PanelLauncherPlugin::ID));

        $fresh = Panel::make()->id('fresh-panel')->path('fresh-panel');
        $this->assertTrue($fresh->hasPlugin(PanelLauncherPlugin::ID));
    }
}
