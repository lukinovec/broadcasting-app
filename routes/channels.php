<?php

use App\Models\User;
use App\Models\Tenant;

tenant_channel('testing-channel', fn (User $user, Tenant $tenant) => true);
