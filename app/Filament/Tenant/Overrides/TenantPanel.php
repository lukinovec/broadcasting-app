<?php

namespace App\Filament\Tenant\Overrides;

use Filament\Panel;
use Illuminate\Database\Eloquent\Model;
use Stancl\Tenancy\Resolvers\RequestDataTenantResolver;

class TenantPanel extends Panel
{
    public function getUrl(?Model $tenant = null): ?string
    {
        $url = parent::getUrl($tenant);

        return $url . '?' . http_build_query([RequestDataTenantResolver::queryParameterName() => tenant()->getTenantKey()]);
    }
}
