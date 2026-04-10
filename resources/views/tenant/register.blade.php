<x-layouts::auth :title="__('Register')">
    <div class="flex flex-col gap-6">
        <x-auth-header :title="__('Register')" :description="__('Create your account and set up your workspace')" />

        <!-- Session Status -->
        <x-auth-session-status class="text-center" :status="session('status')" />

        <form method="POST" action="{{ route('tenant.register') }}" class="flex flex-col gap-6">
            @csrf

            <!-- Domain -->
            <flux:input
                name="domain"
                :label="__('Domain')"
                :value="old('domain')"
                type="text"
                required
                autofocus
                autocomplete="off"
                :placeholder="__('your-domain')"
                :description="__('Only letters, numbers and hyphens.')"
            />

            <!-- Name -->
            <flux:input
                name="name"
                :label="__('Name')"
                :value="old('name')"
                type="text"
                required
                autocomplete="name"
                :placeholder="__('Full name')"
            />

            <!-- Email Address -->
            <flux:input
                name="email"
                :label="__('Email address')"
                :value="old('email')"
                type="email"
                required
                autocomplete="email"
                placeholder="email@example.com"
            />

            <!-- Password -->
            <flux:input
                name="password"
                :label="__('Password')"
                type="password"
                required
                autocomplete="new-password"
                :placeholder="__('Password')"
                viewable
            />

            <!-- Confirm Password -->
            <flux:input
                name="password_confirmation"
                :label="__('Confirm password')"
                type="password"
                required
                autocomplete="new-password"
                :placeholder="__('Confirm password')"
                viewable
            />

            <flux:button type="submit" variant="primary" class="w-full">
                {{ __('Create organisation') }}
            </flux:button>
        </form>
    </div>
</x-layouts::auth>
