<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}" class="dark">
    <head>
        @include('partials.head')
    </head>
    <body class="min-h-screen bg-white dark:bg-zinc-800">
        <flux:sidebar sticky stashable class="border-e border-zinc-200 bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-900">
            <flux:sidebar.toggle class="lg:hidden" icon="x-mark" />

            <a href="{{ route('dashboard') }}" class="me-5 flex items-center space-x-2 rtl:space-x-reverse" wire:navigate>
                <x-app-logo />
            </a>

            <flux:navlist variant="outline">
                <flux:navlist.group :heading="__('')" class="grid">
                    <flux:navlist.item icon="home" :href="route('dashboard')" :current="request()->routeIs('dashboard')" wire:navigate>{{ __('Dashboard') }}</flux:navlist.item>
                    @if(auth()->user()->hasPermissionTo('view_all_user'))
                        <flux:navlist.item icon="users" :href="route('users.index')" :current="request()->routeIs('users.index')" wire:navigate>{{ __('Users') }}</flux:navlist.item>
                    @endif
                    @if(auth()->user()->hasPermissionTo('view_all_role'))
                    <flux:navlist.item icon="users" :href="route('roles.index')" :current="request()->routeIs('roles.index')" wire:navigate>{{ __('Roles') }}</flux:navlist.item>
                    @endif
                    @if(auth()->user()->hasPermissionTo('view_all_permission'))
                        <flux:navlist.item icon="users" :href="route('permissions.index')" :current="request()->routeIs('permissions.index')" wire:navigate>{{ __('Permissions') }}</flux:navlist.item>
                    @endif
                    @if(auth()->user()->hasPermissionTo('view_all_company'))
                        <flux:navlist.item icon="users" :href="route('companies.index')" :current="request()->routeIs('companies.index')" wire:navigate>{{ __('Companies') }}</flux:navlist.item>
                    @endif
                    @if(auth()->user()->hasPermissionTo('view_all_document'))
                        <flux:navlist.item icon="users" :href="route('documents.index')" :current="request()->routeIs('documents.index')" wire:navigate>{{ __('Documents') }}</flux:navlist.item>
                    @endif
                    @if(auth()->user()->hasPermissionTo('view_all_requiredapproval'))
                        <flux:navlist.item icon="users" :href="route('required-approvals.index')" :current="request()->routeIs('required-approvals.index')" wire:navigate>{{ __('Required Approvals') }}</flux:navlist.item>
                    @endif
                    @if(auth()->user()->hasPermissionTo('view_all_equipment'))
                        <flux:navlist.item icon="users" :href="route('equipment.index')" :current="request()->routeIs('equipment.index')" wire:navigate>{{ __('Equipment') }}</flux:navlist.item>
                    @endif
                    @if(collect(\App\Support\SubmittalPermission::viewScopes())->contains(fn ($permission) => auth()->user()->hasPermissionTo($permission)))
                        @php($unactionedSubmittalsCount = array_sum(app(\App\Services\Submittals\SubmittalListing::class)->unactionedCounts()))
                        <flux:navlist.item
                            icon="folder-open"
                            :href="route('submittals.index')"
                            :current="request()->routeIs('submittals.*') || request()->routeIs('tr.*') || request()->routeIs('ir.*') || request()->routeIs('rfssa.*') || request()->routeIs('rfsa.*') || request()->routeIs('mir.*') || request()->routeIs('dr.*') || request()->routeIs('dr2.*') || request()->routeIs('dr3.*') || request()->routeIs('dr4.*') || request()->routeIs('dr5.*') || request()->routeIs('ncr.*') || request()->routeIs('svn.*')"
                            wire:navigate
                            x-data="{ count: {{ $unactionedSubmittalsCount }} }"
                            x-on:submittal-counts-updated.window="count = $event.detail.total"
                        >
                            <span class="flex w-full items-center justify-between gap-2">
                                <span>{{ __('Submittals') }}</span>
                                <span
                                    x-show="count > 0"
                                    x-cloak
                                    class="inline-flex min-w-5 items-center justify-center rounded-full bg-red-100 px-1.5 py-0.5 text-[11px] font-semibold leading-none text-red-700 dark:bg-red-900/40 dark:text-red-200"
                                    x-text="count"
                                ></span>
                            </span>
                        </flux:navlist.item>
                    @endif
                    @if(auth()->user()->hasPermissionTo('update_setting'))
                        <flux:navlist.item icon="users" :href="route('project-settings.edit')" :current="request()->routeIs('project-settings.edit')" wire:navigate>{{ __('Project Settings') }}</flux:navlist.item>
                    @endif
                </flux:navlist.group>
            </flux:navlist>

            <flux:spacer />

            <flux:radio.group x-data variant="segmented">
                <flux:radio :checked="auth()->user()->locale === 'en'" href="{{ route('users.updateLocale', ['locale' => 'en']) }}" wire:navigate>English</flux:radio>
                <flux:radio :checked="auth()->user()->locale === 'ar'" href="{{ route('users.updateLocale', ['locale' => 'ar']) }}" wire:navigate>عربي</flux:radio>
            </flux:radio.group>



            <!-- Desktop User Menu -->
            <flux:dropdown class="hidden lg:block" position="bottom" align="start">
                <flux:profile
                    :name="auth()->user()->name"
                    :initials="auth()->user()->initials()"
                    icon:trailing="chevrons-up-down"
                />

                <flux:menu class="w-[220px]">
                    <flux:menu.radio.group>
                        <div class="p-0 text-sm font-normal">
                            <div class="flex items-center gap-2 px-1 py-1.5 text-start text-sm">
                                <span class="relative flex h-8 w-8 shrink-0 overflow-hidden rounded-lg">
                                    <span
                                        class="flex h-full w-full items-center justify-center rounded-lg bg-neutral-200 text-black dark:bg-neutral-700 dark:text-white"
                                    >
                                        {{ auth()->user()->initials() }}
                                    </span>
                                </span>

                                <div class="grid flex-1 text-start text-sm leading-tight">
                                    <span class="truncate font-semibold">{{ auth()->user()->name }}</span>
                                    <span class="truncate text-xs">{{ auth()->user()->email }}</span>
                                </div>
                            </div>
                        </div>
                    </flux:menu.radio.group>

                    <flux:menu.separator />

                    <flux:menu.radio.group>
                        <flux:menu.item :href="route('settings.profile')" icon="cog" wire:navigate>{{ __('Settings') }}</flux:menu.item>
                    </flux:menu.radio.group>

                    <flux:menu.separator />

                    <form method="POST" action="{{ route('logout') }}" class="w-full">
                        @csrf
                        <flux:menu.item as="button" type="submit" icon="arrow-right-start-on-rectangle" class="w-full">
                            {{ __('Log Out') }}
                        </flux:menu.item>
                    </form>
                </flux:menu>
            </flux:dropdown>
        </flux:sidebar>

        <!-- Mobile User Menu -->
        <flux:header class="lg:hidden">
            <flux:sidebar.toggle class="lg:hidden" icon="bars-2" inset="left" />

            <flux:spacer />

            <flux:dropdown position="top" align="end">
                <flux:profile
                    :initials="auth()->user()->initials()"
                    icon-trailing="chevron-down"
                />

                <flux:menu>
                    <flux:menu.radio.group>
                        <div class="p-0 text-sm font-normal">
                            <div class="flex items-center gap-2 px-1 py-1.5 text-start text-sm">
                                <span class="relative flex h-8 w-8 shrink-0 overflow-hidden rounded-lg">
                                    <span
                                        class="flex h-full w-full items-center justify-center rounded-lg bg-neutral-200 text-black dark:bg-neutral-700 dark:text-white"
                                    >
                                        {{ auth()->user()->initials() }}
                                    </span>
                                </span>

                                <div class="grid flex-1 text-start text-sm leading-tight">
                                    <span class="truncate font-semibold">{{ auth()->user()->name }}</span>
                                    <span class="truncate text-xs">{{ auth()->user()->email }}</span>
                                </div>
                            </div>
                        </div>
                    </flux:menu.radio.group>

                    <flux:menu.separator />

                    <flux:menu.radio.group>
                        <flux:menu.item :href="route('settings.profile')" icon="cog" wire:navigate>{{ __('Settings') }}</flux:menu.item>
                    </flux:menu.radio.group>

                    <flux:menu.separator />

                    <form method="POST" action="{{ route('logout') }}" class="w-full">
                        @csrf
                        <flux:menu.item as="button" type="submit" icon="arrow-right-start-on-rectangle" class="w-full">
                            {{ __('Log Out') }}
                        </flux:menu.item>
                    </form>
                </flux:menu>
            </flux:dropdown>
        </flux:header>

        {{ $slot }}

        @fluxScripts
    </body>
</html>
