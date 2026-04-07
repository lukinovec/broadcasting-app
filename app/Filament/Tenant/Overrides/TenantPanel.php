<?php

declare(strict_types=1);

namespace App\Filament\Tenant\Overrides;

use Filament\Panel;

class TenantPanel extends Panel
{
    protected string $routeNamePrefix = '';

    public function generateRouteName(string $name): string
    {
        return $this->routeNamePrefix . parent::generateRouteName($name);
    }

    public function routeNamePrefix(string $prefix): static
    {
        $this->routeNamePrefix = $prefix;

        return $this;
    }
}
