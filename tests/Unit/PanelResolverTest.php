<?php

declare(strict_types=1);

namespace Coolsam\PanelLauncher\Tests\Unit;

use Coolsam\PanelLauncher\PanelLauncher;
use Coolsam\PanelLauncher\PanelLauncherOptions;
use Coolsam\PanelLauncher\Support\PanelLauncherRegistry;
use Coolsam\PanelLauncher\Tests\TestCase;
use Filament\Facades\Filament;
use Filament\Panel;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Support\Facades\Auth;

final class PanelResolverTest extends TestCase
{
    public function test_panels_respect_auth_exclude_hidden_labels_and_sort(): void
    {
        $this->assertTrue(PanelLauncher::make()->panels()->isEmpty());

        $user = $this->actingAsPanelUser();
        Filament::setCurrentPanel(Filament::getPanel('admin'));

        $ids = PanelLauncher::make()->panels()->pluck('id')->all();
        $this->assertContains('admin', $ids);
        $this->assertContains('app', $ids);
        $this->assertNotContains('secret', $ids);

        $app = PanelLauncher::make()->panels()->firstWhere('id', 'app');
        $this->assertSame('Application', $app?->label);
        $this->assertFalse($app?->isCurrent);

        $admin = PanelLauncher::make()->panels()->firstWhere('id', 'admin');
        $this->assertTrue($admin?->isCurrent);
        $this->assertSame('Admin', $admin?->label);

        // Registry label wins over global maps.
        $registry = app(PanelLauncherRegistry::class);
        $registry->register(Filament::getPanel('admin'), PanelLauncherOptions::make()->label('Headquarters'));
        $registry->register(Filament::getPanel('app'), PanelLauncherOptions::make());

        $launcher = PanelLauncher::make()->sort(['app', 'admin'])->labels(['admin' => 'HQ']);

        $ordered = $launcher->panels()->pluck('id')->all();
        $this->assertSame(['app', 'admin'], array_values(array_intersect($ordered, ['app', 'admin'])));
        $this->assertSame('Headquarters', $launcher->panels()->firstWhere('id', 'admin')?->label);

        $registry->register(Filament::getPanel('admin'), PanelLauncherOptions::make());
        $this->assertSame('HQ', PanelLauncher::make()->labels(['admin' => 'HQ'])->panels()->firstWhere('id', 'admin')?->label);

        $user->allowedPanels = ['admin'];
        $this->assertSame(['admin'], PanelLauncher::make()->panels()->pluck('id')->all());

        $user->allowedPanels = null;
        $user->allowPanelAccess = false;
        $this->assertTrue(PanelLauncher::make()->panels()->isEmpty());
    }

    public function test_label_falls_back_to_headline_when_brand_empty(): void
    {
        $this->actingAsPanelUser();

        $panel = Panel::make()->id('hr-desk')->path('hr-desk')->brandName('   ');
        $resolver = PanelLauncher::make()->resolver();
        $method = new \ReflectionMethod($resolver, 'labelFor');
        $method->setAccessible(true);

        $label = $method->invoke($resolver, $panel, new PanelLauncherRegistry);
        $this->assertSame('Hr Desk', $label);
    }

    public function test_exclude_and_unsorted_hash_order_branches(): void
    {
        $this->actingAsPanelUser();
        Filament::setCurrentPanel(Filament::getPanel('admin'));

        $registry = app(PanelLauncherRegistry::class);
        $registry->register(Filament::getPanel('admin'), PanelLauncherOptions::make());
        $registry->register(Filament::getPanel('app'), PanelLauncherOptions::make());

        $excluded = PanelLauncher::make()->exclude(['admin'])->panels()->pluck('id')->all();
        $this->assertNotContains('admin', $excluded);
        $this->assertContains('app', $excluded);

        // No registry sort and no global sort → crc32 branch.
        $ids = PanelLauncher::make()->sort([])->panels()->pluck('id')->all();
        $this->assertNotEmpty($ids);
    }

    public function test_guest_cannot_access_panels(): void
    {
        Auth::logout();
        Filament::setCurrentPanel(Filament::getPanel('admin'));

        $this->assertTrue(PanelLauncher::make()->panels()->isEmpty());
    }

    public function test_user_without_can_access_panel_method_is_allowed(): void
    {
        $user = new class extends Authenticatable
        {
            public $id = 1;

            public function getAuthIdentifier()
            {
                return 1;
            }
        };

        Auth::login($user);
        Filament::setCurrentPanel(Filament::getPanel('admin'));

        $this->assertGreaterThan(0, PanelLauncher::make()->panels()->count());
    }
}
