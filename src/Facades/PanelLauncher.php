<?php

declare(strict_types=1);

namespace Coolsam\PanelLauncher\Facades;

use Coolsam\PanelLauncher\PanelLauncher as PanelLauncherManager;
use Illuminate\Support\Facades\Facade;

/**
 * @method static void configureUsing(\Closure $callback)
 * @method static PanelLauncherManager make()
 * @method static \Illuminate\Support\Collection panels()
 * @method static string getRenderHook()
 *
 * @see PanelLauncherManager
 */
class PanelLauncher extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return PanelLauncherManager::class;
    }
}
