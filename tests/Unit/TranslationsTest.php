<?php

declare(strict_types=1);

namespace Coolsam\PanelLauncher\Tests\Unit;

use Coolsam\PanelLauncher\Tests\TestCase;
use Illuminate\Support\Facades\File;

final class TranslationsTest extends TestCase
{
    public function test_translator_namespace_resolves_english_keys(): void
    {
        $this->assertSame('Applications', __('filament-panel-launcher::launcher.applications'));
        $this->assertSame('Open applications', __('filament-panel-launcher::launcher.open'));
        $this->assertSame('Close applications', __('filament-panel-launcher::launcher.close'));
        $this->assertSame('No panels available.', __('filament-panel-launcher::launcher.empty'));
        $this->assertSame('Current', __('filament-panel-launcher::launcher.current'));
    }

    public function test_german_locale_resolves_keys(): void
    {
        $this->app->setLocale('de');

        $this->assertSame('Anwendungen', __('filament-panel-launcher::launcher.applications'));
        $this->assertSame('Anwendungen öffnen', __('filament-panel-launcher::launcher.open'));
        $this->assertSame('Anwendungen schließen', __('filament-panel-launcher::launcher.close'));
    }

    public function test_arabic_and_japanese_spot_checks(): void
    {
        $this->app->setLocale('ar');
        $this->assertSame('التطبيقات', __('filament-panel-launcher::launcher.applications'));
        $this->assertSame('فتح التطبيقات', __('filament-panel-launcher::launcher.open'));

        $this->app->setLocale('ja');
        $this->assertSame('アプリケーション', __('filament-panel-launcher::launcher.applications'));
        $this->assertSame('アプリケーションを開く', __('filament-panel-launcher::launcher.open'));
    }

    public function test_all_filament_locales_have_translation_files(): void
    {
        $packageRoot = dirname(__DIR__, 2);
        $filamentLocales = collect(File::directories("{$packageRoot}/vendor/filament/filament/resources/lang"))
            ->map(fn (string $path): string => basename($path))
            ->sort()
            ->values()
            ->all();

        $this->assertNotEmpty($filamentLocales);

        $requiredKeys = ['applications', 'open', 'close', 'empty', 'current'];

        foreach ($filamentLocales as $locale) {
            $path = "{$packageRoot}/resources/lang/{$locale}/launcher.php";
            $this->assertFileExists($path, "Missing translation file for locale [{$locale}]");

            /** @var array<string, mixed> $translations */
            $translations = require $path;
            $this->assertIsArray($translations);

            foreach ($requiredKeys as $key) {
                $this->assertArrayHasKey($key, $translations, "Locale [{$locale}] missing key [{$key}]");
                $this->assertIsString($translations[$key]);
                $this->assertNotSame('', trim($translations[$key]));
            }
        }
    }

    public function test_translations_are_publishable(): void
    {
        $this->artisan('vendor:publish', [
            '--tag' => 'filament-panel-launcher-translations',
        ])->assertSuccessful();

        $this->assertFileExists(lang_path('vendor/filament-panel-launcher/en/launcher.php'));
    }
}
