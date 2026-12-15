# Filament Panel Launcher

Odoo-style full-screen **Applications** launcher for multi-panel Filament apps. A waffle control on every panel opens a grid of all panels the user can access.

## Requirements

- PHP 8.2+
- Filament `^4.5|^5.0`

## Installation

```bash
composer require coolsam/filament-panel-launcher
```

Publish the config (optional):

```bash
php artisan vendor:publish --tag=filament-panel-launcher-config
```

If you use a custom Filament theme, add:

```css
@source '../../../../vendor/coolsam/filament-panel-launcher/resources/views/**/*.blade.php';
@source '../../../../vendor/coolsam/filament-panel-launcher/resources/css/panel-launcher.css';
```

Then rebuild the theme. Also run:

```bash
php artisan filament:assets
```

## Usage

By default the package **auto-registers** on every panel via `Panel::configureUsing`. No per-panel plugin call is required.

### Per-panel metadata (preferred)

Each panel owns its tile via `->launcher()`:

```php
use Coolsam\PanelLauncher\PanelLauncherOptions;
use Filament\Support\Colors\Color;
use Filament\Support\Icons\Heroicon;

return $panel
    ->id('hr')
    ->path('hr')
    ->brandName('HR')
    ->launcher(fn (PanelLauncherOptions $launcher) => $launcher
        ->icon(Heroicon::OutlinedUsers)
        ->accent(Color::Rose)
        ->label('Human Resources') // optional; defaults to brandName
        ->sort(20)                 // lower first
        ->hidden(false)            // omit from the grid when true
    );
```

Or pass a prebuilt object:

```php
->launcher(
    PanelLauncherOptions::make()
        ->icon(asset('images/panels/hr.svg'))
        ->sort(10)
);
```

Resolution order for icon / accent / label: **panel `->launcher()`** → global config / `PanelLauncher::configureUsing` maps → `brandLogo` / panel `primary` → package defaults.

### Global overrides (optional)

```php
use Coolsam\PanelLauncher\PanelLauncher;
use Filament\Support\Colors\Color;
use Filament\Support\Icons\Heroicon;

PanelLauncher::configureUsing(function (PanelLauncher $launcher): void {
    $launcher
        ->icons([
            'admin' => Heroicon::OutlinedCog6Tooth,
        ])
        ->accents([
            'admin' => Color::Amber,
        ])
        ->sort(['hr', 'admin'])
        ->exclude(['secret-panel']);
});
```

## IDE autocomplete

`->launcher()` is a Filament `Panel` mixin. Editors need a declared `@method`:

| Tool | How |
|------|-----|
| **VS Code (Intelephense)** / PhpStorm | Indexes `vendor/coolsam/filament-panel-launcher/ide/_ide_helper_panel_launcher.php` (not Composer-autoloaded). If ignored, add that folder to `intelephense.environment.includePaths`. |
| **PHPStan / Larastan** | Auto-includes `extension.neon` stubs when using `phpstan/extension-installer`; otherwise `includes: [vendor/coolsam/filament-panel-launcher/extension.neon]`. |
| **ide-helper** (optional) | Typed mixins are picked up by `php artisan ide-helper:generate` in the app. |

## Icons

| Kind | How | Look |
|------|-----|------|
| Default | Odoo-style multi-color SVG | Full color in the white tile |
| `->launcher()->icon()` / `brandLogo` string | Image or Heroicon | Per kind |
| Heroicon / `heroicon-*` | Monochrome | Tinted with accent |
| Custom image path/URL / Htmlable | Full color | No recolor |

## Layout & appearance

The open launcher **keeps the Filament topbar** and replaces only the sidebar + main area below it (Odoo-style), not a full-viewport modal. Click the waffle again (or press Escape) to close.

Apps sit as **white squircles** on a lavender backdrop (dark mode: charcoal tiles on a dark geometric backdrop). Override the backdrop:

```php
PanelLauncher::configureUsing(function (PanelLauncher $launcher): void {
    $launcher
        ->background('images/apps-bg.svg')       // or full URL
        ->darkBackground('images/apps-bg-dark.svg');
});
```

Or in config: `background` / `background_dark`. `null` uses the packaged SVG backgrounds.

The waffle control is a tight **3×3** grid icon.

## Mobile

The waffle mounts on `PanelsRenderHook::TOPBAR_START` so it appears **before** Filament’s sidebar hamburger on small screens (`fi-topbar-start` / logo hooks are hidden below `lg`).

Translation keys use the `filament-panel-launcher::` namespace. Blade views use the `panel-launcher::` view namespace.

## Config

See [`config/filament-panel-launcher.php`](config/filament-panel-launcher.php).

## License

MIT
