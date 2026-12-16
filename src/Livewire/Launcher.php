<?php

declare(strict_types=1);

namespace Coolsam\PanelLauncher\Livewire;

use Coolsam\PanelLauncher\PanelLauncher;
use Coolsam\PanelLauncher\PanelLauncherPlugin;
use Filament\Facades\Filament;
use Illuminate\Contracts\View\View;
use Livewire\Component;

class Launcher extends Component
{
    public function render(): View
    {
        $launcher = $this->resolveLauncher();
        $panels = $launcher->panels();

        // Switching only makes sense with two or more reachable panels.
        if ($panels->count() < 2) {
            return view('panel-launcher::livewire.launcher-hidden');
        }

        return view('panel-launcher::livewire.launcher', [
            'panels' => $panels,
            'background' => $launcher->getBackgroundUrl(),
            'darkBackground' => $launcher->getDarkBackgroundUrl(),
            'waffleSvg' => $this->waffleSvg(),
        ]);
    }

    protected function resolveLauncher(): PanelLauncher
    {
        $panel = Filament::getCurrentOrDefaultPanel();

        if ($panel?->hasPlugin(PanelLauncherPlugin::ID)) {
            /** @var PanelLauncherPlugin $plugin */
            $plugin = $panel->getPlugin(PanelLauncherPlugin::ID);

            return $plugin->launcher();
        }

        return PanelLauncher::make();
    }

    protected function waffleSvg(): string
    {
        $path = dirname(__DIR__, 2).'/resources/svg/waffle.svg';

        return is_file($path) ? (string) file_get_contents($path) : '';
    }
}
