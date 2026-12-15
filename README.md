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

App-wide customization in a service provider:

```php
use Coolsam\PanelLauncher\PanelLauncher;
use Filament\Support\Colors\Color;
use Filament\Support\Icons\Heroicon;

PanelLauncher::configureUsing(function (PanelLauncher $launcher): void {
    $launcher
        ->icons([
            'admin' => Heroicon::OutlinedCog6Tooth,
            'hr' => asset('images/panels/hr.svg'), // multi-color image
        ])
        ->accents([
            'admin' => Color::Amber,
        ])
        ->labels([
            'admin' => 'Admin',
        ])
        ->sort(['hr', 'admin'])
        ->exclude(['secret-panel']);
});
```

Or register manually on a panel (and set `auto_register` to `false` in config):

```php
use Coolsam\PanelLauncher\PanelLauncherPlugin;

$panel->plugin(
    PanelLauncherPlugin::make()
        ->icons(['app' => Heroicon::OutlinedHome])
);
```

Translation keys use the `filament-panel-launcher::` namespace (e.g. `filament-panel-launcher::launcher.applications`). Blade views use the `panel-launcher::` view namespace.

## Icons

| Kind | How | Look |
|------|-----|------|
| Default | Odoo-style multi-color SVG | Full color in the white tile |
| `brandLogo` string/URL | Image | Full color |
| `brandLogo` Htmlable | HTML/SVG | Full color |
| Heroicon / `heroicon-*` | Monochrome | Tinted with panel accent |
| Custom image path/URL | Image | Full color |

Accents resolve from config/`accents()`, then the panel `primary` color, then a hashed default palette.

## Mobile

The waffle mounts on `PanelsRenderHook::TOPBAR_START` so it appears **before** Filament’s sidebar hamburger on small screens (`fi-topbar-start` / logo hooks are hidden below `lg`).

## Config

See [`config/filament-panel-launcher.php`](config/filament-panel-launcher.php).

## License

MIT
