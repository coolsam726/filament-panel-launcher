# Filament Panel Launcher

Odoo-style **Applications** launcher for multi-panel [Filament](https://filamentphp.com) apps. A waffle control on every panel opens a grid of all panels the user can access — below the topbar, with accented tiles and light/dark backdrops.

[![CI](https://img.shields.io/github/actions/workflow/status/coolsam726/filament-panel-launcher/tests.yml?branch=main&label=CI&style=for-the-badge&logo=github)](https://github.com/coolsam726/filament-panel-launcher/actions/workflows/tests.yml)
[![Coverage](https://img.shields.io/badge/coverage-100%25-brightgreen?style=for-the-badge)](https://github.com/coolsam726/filament-panel-launcher/actions/workflows/tests.yml)
[![Filament](https://img.shields.io/badge/Filament-4.x%20%7C%205.x-fdae4b?style=for-the-badge)](https://filamentphp.com)
[![Packagist Downloads](https://img.shields.io/packagist/dt/coolsam/filament-panel-launcher?style=for-the-badge&logo=packagist&logoColor=white)](https://packagist.org/packages/coolsam/filament-panel-launcher)
[![PHP Version](https://img.shields.io/badge/PHP-8.2%2B-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://www.php.net)
[![License](https://img.shields.io/github/license/coolsam726/filament-panel-launcher?style=for-the-badge)](LICENSE.md)
[![Latest Version on Packagist](https://img.shields.io/packagist/v/coolsam/filament-panel-launcher?style=for-the-badge&logo=packagist&logoColor=white)](https://packagist.org/packages/coolsam/filament-panel-launcher)

![Filament Panel Launcher](./docs/images/filament-2560x1440.jpg)

## Contents

- [Overview](#overview)
- [Features](#features)
- [Requirements](#requirements)
- [Installation](#installation)
- [Usage](#usage)
- [Icons](#icons)
- [Layout & appearance](#layout--appearance)
- [Mobile](#mobile)
- [IDE autocomplete](#ide-autocomplete)
- [Config](#config)
- [Testing](#testing)
- [Changelog](#changelog)
- [Contributing](#contributing)
- [License](#license)

## Overview

When an app has many Filament panels (Admin, CRM, HR, …), users need a fast way to jump between them. **Panel Launcher** mounts a waffle button on `TOPBAR_START`, then opens an Odoo-style applications grid **under the Filament topbar** (sidebar + main replaced while open). Escape or the waffle closes it.

The waffle is shown only when the signed-in user can reach **two or more** panels (after `canAccessPanel`, excludes, and `->launcher()->hidden()`). With a single accessible panel, nothing is rendered.

| Light | Dark |
|-------|------|
| ![Launcher open (light)](./docs/images/launcher-open-light.jpg) | ![Launcher open (dark)](./docs/images/launcher-open-dark.jpg) |

| Closed waffle | Open from CRM |
|---------------|---------------|
| ![Waffle on Admin (light)](./docs/images/waffle-closed-light.jpg) | ![Launcher from CRM](./docs/images/launcher-crm-light.jpg) |

## Features

- **Auto-register** on every panel via `Panel::configureUsing` (opt out per panel or globally)
- **Hidden automatically** when fewer than two panels are accessible for the current user
- Per-panel tile metadata with `->launcher()` (icon, accent, label, sort, hidden)
- Global overrides via `PanelLauncher::configureUsing()` / config maps
- Heroicon, image, HTML, and default multi-color SVG icons
- Packaged light/dark SVG backdrops (overridable)
- Mobile-friendly waffle on `TOPBAR_START` (before the sidebar hamburger)
- Open/close transitions with staggered tile entrance
- IDE helpers for PhpStorm / Intelephense / PHPStan

## Requirements

| Package | Version |
|---------|---------|
| PHP | 8.2+ |
| Filament | 4.5+ or 5.x |
| Laravel | 11.x – 13.x (via Filament / Testbench) |

## Installation

```bash
composer require coolsam/filament-panel-launcher
```

Publish the config (optional):

```bash
php artisan vendor:publish --tag=filament-panel-launcher-config
```

Publish translations (optional — override any of the bundled Filament locales):

```bash
php artisan vendor:publish --tag=filament-panel-launcher-translations
```

If you use a custom Filament theme, add:

```css
@source '../../../../vendor/coolsam/filament-panel-launcher/resources/views/**/*.blade.php';
@source '../../../../vendor/coolsam/filament-panel-launcher/resources/css/panel-launcher.css';
```

Then rebuild the theme and run:

```bash
php artisan filament:assets
```

By default the package **auto-registers** on every panel. No per-panel `->plugin()` call is required unless you disable auto-register or want plugin-scoped options.

### Manual plugin registration

```php
use Coolsam\PanelLauncher\PanelLauncherPlugin;

public function panel(Panel $panel): Panel
{
    return $panel
        // ...
        ->plugin(PanelLauncherPlugin::make());
}
```

## Usage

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

Resolution order for icon / accent / label: **panel `->launcher()`** → global config / `PanelLauncher::configureUsing` maps → `brandLogo` / panel **primary color** → package / Filament defaults.

When no launcher accent is set, the tile uses the panel’s configured `primary` color (or Filament’s default primary if the panel has none).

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

## Translations

UI strings ship for every locale Filament supports (`resources/lang/*/launcher.php`). Keys live under the `filament-panel-launcher::` namespace:

| Key | English |
|-----|---------|
| `launcher.applications` | Applications |
| `launcher.open` | Open applications |
| `launcher.close` | Close applications |
| `launcher.empty` | No panels available. |
| `launcher.current` | Current |

Regenerate after Filament adds locales: `php bin/generate-translations.php`. Blade views use the `panel-launcher::` view namespace.

## IDE autocomplete

`->launcher()` is a Filament `Panel` mixin. Editors need a declared `@method`:

| Tool | How |
|------|-----|
| **VS Code (Intelephense)** / PhpStorm | Indexes `vendor/coolsam/filament-panel-launcher/ide/_ide_helper_panel_launcher.php` (not Composer-autoloaded). If ignored, add that folder to `intelephense.environment.includePaths`. |
| **PHPStan / Larastan** | Auto-includes `extension.neon` stubs when using `phpstan/extension-installer`; otherwise `includes: [vendor/coolsam/filament-panel-launcher/extension.neon]`. |
| **ide-helper** (optional) | Typed mixins are picked up by `php artisan ide-helper:generate` in the app. |

## Config

See [`config/filament-panel-launcher.php`](config/filament-panel-launcher.php) for `auto_register`, `exclude`, icon/accent/label/sort maps, render hook, and backgrounds.

## Testing

```bash
composer test
composer test-coverage   # requires pcov/xdebug; asserts 100% line coverage of src/
composer lint
composer analyse
```

## Changelog

See [GitHub releases](https://github.com/coolsam726/filament-panel-launcher/releases) for version history.

## Contributing

Please see [CONTRIBUTING](.github/CONTRIBUTING.md).

## Security

If you discover a security vulnerability, please email the maintainer privately instead of opening a public issue.

## License

The MIT License (MIT). See [LICENSE.md](LICENSE.md).
