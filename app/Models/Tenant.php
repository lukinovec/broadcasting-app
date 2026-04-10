<?php

declare(strict_types=1);

namespace App\Models;

use Exception;
use Stancl\Tenancy\Database\Models\Tenant as BaseTenant;
use Stancl\Tenancy\Database\Concerns\HasDatabase;
use Stancl\Tenancy\Database\Concerns\HasDomains;
use Stancl\Tenancy\Database\Contracts\TenantWithDatabase;
use Stancl\Tenancy\Database\Models\Domain;

class Tenant extends BaseTenant implements TenantWithDatabase
{
    use HasDatabase, HasDomains;

    public function route($route, $parameters = [], $absolute = true): string
    {
        $domain = $this->domains()->first()->domain;

        if(! $domain) {
            throw new Exception('Tenant has no domains');
        }

        $parts = explode('.', $domain);

        if (count($parts) === 1) {
            // Append central domain to the subdomain
            $domain = $domain.'.'.config('tenancy.identification.central_domains')[0];
        }

        return tenant_route($domain, $route, $parameters);
    }

    public function impersonationUrl(int $user_id, string $routeName = 'tenant.dashboard'): string
    {
        $token = tenancy()->impersonate(
            $this,
            $user_id,
            $this->route($routeName), // Or route($routeName, ['tenant' => $this->slug]) with path identification
            'web',
        )->token;

        // Or with path identification:
        // return route('tenant.impersonation.impersonate', ['tenant' => $this->slug, 'token' => $token]);
        return $this->route('tenant.impersonate', ['token' => $token]);
    }
}
