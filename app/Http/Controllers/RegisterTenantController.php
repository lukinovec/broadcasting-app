<?php

namespace App\Http\Controllers;

use App\Actions\CreateTenantAction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class RegisterTenantController extends Controller
{
    public function submit(Request $request)
    {
        $data = $request->validate([
            'domain' => [
                'required',
                'string',
                'unique:domains',
                'regex:/^[A-Za-z0-9-]+$/',
            ],
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:tenants',
            'password' => 'required|string|confirmed|max:255',
        ]);

        $data['password'] = Hash::make($data['password']);

        // Pass the domain to the action separately
        // so that it doesn't just end up in tenant's data column
        $domain = $data['domain'] ?? null;
        unset($data['domain']);

        $tenant = (new CreateTenantAction)($data, $domain);
        $admin = $tenant->run(fn() => User::first());

        // Impersonate the admin user created by the CreateTenantAdmin job
        return redirect($tenant->impersonationUrl($admin->id));
    }
}
