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

        return view('panel-launcher::livewire.launcher', [
            'panels' => $launcher->panels(),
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
}
