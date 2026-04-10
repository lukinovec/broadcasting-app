<?php

namespace App\Jobs;

use App\Models\Tenant;
use App\Models\User;

class CreateTenantAdmin
{
    public function __construct(
        protected Tenant $tenant,
    ) {}

    public function handle(): User
    {
        return $this->tenant->run(function ($tenant) {
            $data = $tenant->only(['name', 'email', 'password']);

            $user = User::create($data);

            $tenant->update([
                // We don't need the name and password on the tenant anymore
                'name' => '',
                'password' => '',
                // 'email' => ''
            ]);

            return $user;
        });
    }
}
