<?php

declare(strict_types=1);

namespace Coolsam\PanelLauncher\Tests\Unit;

use Coolsam\PanelLauncher\PanelLauncherOptions;
use Coolsam\PanelLauncher\Tests\TestCase;
use Filament\Support\Colors\Color;
use Filament\Support\Icons\Heroicon;

final class PanelLauncherOptionsTest extends TestCase
{
    public function test_make_and_fluent_accessors(): void
    {
        $options = PanelLauncherOptions::make()
            ->icon(Heroicon::OutlinedHome)
            ->accent(Color::Rose)
            ->label('HR')
            ->sort(5)
            ->hidden(false);

        $this->assertTrue($options->hasIcon());
        $this->assertSame(Heroicon::OutlinedHome, $options->getIcon());
        $this->assertTrue($options->hasAccent());
        $this->assertSame(Color::Rose, $options->getAccent());
        $this->assertTrue($options->hasLabel());
        $this->assertSame('HR', $options->getLabel());
        $this->assertTrue($options->hasSort());
        $this->assertSame(5, $options->getSort());
        $this->assertFalse($options->isHidden());
    }

    public function test_closures_and_empty_label(): void
    {
        $options = PanelLauncherOptions::make()
            ->icon(fn () => 'heroicon-o-home')
            ->accent(fn () => '#fff')
            ->label(fn () => '  ')
            ->sort(fn () => null)
            ->hidden(fn () => true);

        $this->assertSame('heroicon-o-home', $options->getIcon());
        $this->assertSame('#fff', $options->getAccent());
        $this->assertFalse($options->hasLabel());
        $this->assertNull($options->getLabel());
        $this->assertFalse($options->hasSort());
        $this->assertNull($options->getSort());
        $this->assertTrue($options->isHidden());
    }

    public function test_defaults_when_unset(): void
    {
        $options = PanelLauncherOptions::make();

        $this->assertFalse($options->hasIcon());
        $this->assertNull($options->getIcon());
        $this->assertFalse($options->hasAccent());
        $this->assertNull($options->getAccent());
        $this->assertFalse($options->hasLabel());
        $this->assertNull($options->getLabel());
        $this->assertFalse($options->hasSort());
        $this->assertNull($options->getSort());
        $this->assertFalse($options->isHidden());
    }
}
