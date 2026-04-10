<?php

namespace App\Actions;

use App\Models\Tenant;

class CreateTenantAction
{
    public function __invoke(
        array $data,
        string|null $domain = null,
    ): Tenant
    {
        /** @var Tenant $tenant */
        $tenant = Tenant::create($data);

        $tenant->createDomain(['domain' => $domain]);

        return $tenant;
    }
}
