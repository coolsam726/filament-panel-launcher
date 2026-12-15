<?php

declare(strict_types=1);

namespace Coolsam\PanelLauncher\Tests;

use BladeUI\Heroicons\BladeHeroiconsServiceProvider;
use BladeUI\Icons\BladeIconsServiceProvider;
use Coolsam\PanelLauncher\PanelLauncher;
use Coolsam\PanelLauncher\PanelLauncherPlugin;
use Coolsam\PanelLauncher\PanelLauncherServiceProvider;
use Coolsam\PanelLauncher\Tests\Models\User;
use Coolsam\PanelLauncher\Tests\Providers\AdminPanelProvider;
use Coolsam\PanelLauncher\Tests\Providers\AppPanelProvider;
use Coolsam\PanelLauncher\Tests\Providers\HiddenPanelProvider;
use Filament\Actions\ActionsServiceProvider;
use Filament\FilamentServiceProvider;
use Filament\Forms\FormsServiceProvider;
use Filament\Infolists\InfolistsServiceProvider;
use Filament\Notifications\NotificationsServiceProvider;
use Filament\QueryBuilder\QueryBuilderServiceProvider;
use Filament\Schemas\SchemasServiceProvider;
use Filament\Support\SupportServiceProvider;
use Filament\Tables\TablesServiceProvider;
use Filament\Widgets\WidgetsServiceProvider;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Livewire\LivewireServiceProvider;
use Orchestra\Testbench\TestCase as Orchestra;
use ReflectionProperty;

abstract class TestCase extends Orchestra
{
    protected function getPackageProviders($app): array
    {
        return [
            LivewireServiceProvider::class,
            BladeIconsServiceProvider::class,
            BladeHeroiconsServiceProvider::class,
            SupportServiceProvider::class,
            ActionsServiceProvider::class,
            FormsServiceProvider::class,
            InfolistsServiceProvider::class,
            NotificationsServiceProvider::class,
            SchemasServiceProvider::class,
            TablesServiceProvider::class,
            WidgetsServiceProvider::class,
            QueryBuilderServiceProvider::class,
            // Register before Filament so Panel::mixin exists when panels resolve.
            PanelLauncherServiceProvider::class,
            FilamentServiceProvider::class,
            AdminPanelProvider::class,
            AppPanelProvider::class,
            HiddenPanelProvider::class,
        ];
    }

    protected function defineEnvironment($app): void
    {
        $app['config']->set('app.key', 'base64:2fl+Ktvkfl+Fuz4Qp/A75G2RTiWVA/ZoKZvp6fiiM10=');
        $app['config']->set('database.default', 'sqlite');
        $app['config']->set('database.connections.sqlite', [
            'driver' => 'sqlite',
            'database' => ':memory:',
            'prefix' => '',
            'foreign_key_constraints' => true,
        ]);
        $app['config']->set('auth.providers.users.model', User::class);
        $app['config']->set('auth.guards.web.driver', 'session');
        $app['config']->set('auth.guards.web.provider', 'users');
        $app['config']->set('mail.default', 'array');
        $app['config']->set('queue.default', 'sync');
        $app['config']->set('broadcasting.default', 'null');
        $app['config']->set('filament-panel-launcher.auto_register', true);
    }

    protected function setUp(): void
    {
        PanelLauncherPlugin::flushRegisteredHook();
        PanelLauncherServiceProvider::flushMixinRegistration();

        parent::setUp();

        Schema::create('users', function (Blueprint $table): void {
            $table->id();
            $table->string('name')->nullable();
            $table->string('email')->nullable();
            $table->string('password')->nullable();
        });

        $this->clearConfigureUsing();
    }

    protected function tearDown(): void
    {
        $this->clearConfigureUsing();

        parent::tearDown();
    }

    protected function actingAsPanelUser(?User $user = null): User
    {
        $user ??= User::query()->create([
            'name' => 'Tester',
            'email' => 'tester@example.com',
            'password' => 'secret',
        ]);

        $this->actingAs($user);

        return $user;
    }

    protected function clearConfigureUsing(): void
    {
        $configure = new ReflectionProperty(PanelLauncher::class, 'configureUsing');
        $configure->setValue(null, null);
    }
}
