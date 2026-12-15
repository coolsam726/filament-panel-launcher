<?php

declare(strict_types=1);

namespace Coolsam\PanelLauncher\Tests\Models;

use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable implements FilamentUser
{
    protected $guarded = [];

    public $timestamps = false;

    protected $table = 'users';

    public bool $allowPanelAccess = true;

    /** @var list<string>|null */
    public ?array $allowedPanels = null;

    public function canAccessPanel(Panel $panel): bool
    {
        if ($this->allowedPanels !== null) {
            return in_array($panel->getId(), $this->allowedPanels, true);
        }

        return $this->allowPanelAccess;
    }
}
