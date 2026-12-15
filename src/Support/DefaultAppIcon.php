<?php

declare(strict_types=1);

namespace Coolsam\PanelLauncher\Support;

use Illuminate\Support\HtmlString;

final class DefaultAppIcon
{
    public static function html(): HtmlString
    {
        $path = dirname(__DIR__, 2) . '/resources/svg/default-app-icon.svg';
        $svg = is_file($path) ? (string) file_get_contents($path) : self::fallbackSvg();

        return new HtmlString($svg);
    }

    private static function fallbackSvg(): string
    {
        return <<<'SVG'
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 64 64" fill="none" aria-hidden="true">
  <rect x="6" y="6" width="24" height="24" rx="7" fill="#714B67"/>
  <rect x="34" y="6" width="24" height="24" rx="7" fill="#00A09D"/>
  <rect x="6" y="34" width="24" height="24" rx="7" fill="#F6C244"/>
  <rect x="34" y="34" width="24" height="24" rx="7" fill="#5B6ABF"/>
</svg>
SVG;
    }
}
