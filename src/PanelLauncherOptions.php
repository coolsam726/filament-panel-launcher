<?php

declare(strict_types=1);

namespace Coolsam\PanelLauncher;

use Closure;
use Filament\Support\Concerns\EvaluatesClosures;

class PanelLauncherOptions
{
    use EvaluatesClosures;

    protected mixed $icon = null;

    protected mixed $accent = null;

    protected string|Closure|null $label = null;

    protected int|Closure|null $sort = null;

    protected bool|Closure $hidden = false;

    public static function make(): static
    {
        return new static;
    }

    public function icon(mixed $icon): static
    {
        $this->icon = $icon;

        return $this;
    }

    public function accent(mixed $accent): static
    {
        $this->accent = $accent;

        return $this;
    }

    public function label(string|Closure|null $label): static
    {
        $this->label = $label;

        return $this;
    }

    public function sort(int|Closure|null $sort): static
    {
        $this->sort = $sort;

        return $this;
    }

    public function hidden(bool|Closure $condition = true): static
    {
        $this->hidden = $condition;

        return $this;
    }

    public function hasIcon(): bool
    {
        return $this->icon !== null;
    }

    public function getIcon(): mixed
    {
        return $this->evaluate($this->icon);
    }

    public function hasAccent(): bool
    {
        if ($this->accent === null) {
            return false;
        }

        $accent = $this->evaluate($this->accent);

        return ! (is_string($accent) && trim($accent) === '');
    }

    public function getAccent(): mixed
    {
        return $this->evaluate($this->accent);
    }

    public function hasLabel(): bool
    {
        $label = $this->evaluate($this->label);

        return is_string($label) && trim($label) !== '';
    }

    public function getLabel(): ?string
    {
        $label = $this->evaluate($this->label);

        return is_string($label) && trim($label) !== '' ? trim($label) : null;
    }

    public function hasSort(): bool
    {
        return $this->evaluate($this->sort) !== null;
    }

    public function getSort(): ?int
    {
        $sort = $this->evaluate($this->sort);

        return is_int($sort) ? $sort : null;
    }

    public function isHidden(): bool
    {
        return (bool) $this->evaluate($this->hidden);
    }
}
