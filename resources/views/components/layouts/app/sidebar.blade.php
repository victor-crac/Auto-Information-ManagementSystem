<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
        @include('partials.head')
        @livewireStyles
        <script src="{{ mix('js/app.js') }}" defer></script>
    </head>
    <body class="min-h-screen bg-white dark:bg-zinc-800">
        <flux:sidebar sticky stashable class="border-e border-zinc-200 bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-900">
            <flux:sidebar.toggle class="lg:hidden" icon="x-mark" />

            <a href="{{ route('dashboard') }}" class="me-5 flex items-center space-x-2 rtl:space-x-reverse" wire:navigate>
                <x-app-logo />
            </a>
            <flux:navlist variant="outline">
                <flux:navlist.group :heading="__('S E C R E T A R I A T')" class="grid bold">
                    <flux:navlist.item icon="home" :href="route('dashboard')" :current="request()->routeIs('dashboard')" wire:navigate>{{ __('Dashboard') }}</flux:navlist.item>
                </flux:navlist.group>

       {{-- @php
    $companyId = request()->route('company')?->id ?? request()->route('company');
    @endphp --}}

                @php
                 $companyId = auth()->user()?->company_id;
                @endphp

                {{-- Another NAV ITEMS --}}
                <flux:navlist.item icon="inbox" badge="12" href="#">Inbox</flux:navlist.item>
                <flux:navlist.item icon="document-text" href="{{ route('company.documents') }}">Documents</flux:navlist.item>
                <flux:navlist.item icon="calendar" href="#">Calendar</flux:navlist.item>
                <flux:navlist.item icon="calendar" href="{{ route('member.certificate') }}"> Member Certificate</flux:navlist.item>

                <flux:navlist.item icon="receipt-percent" href="{{ route('admin.invoices.upload') }}">Invoices</flux:navlist.item>
                <flux:navlist.item icon="calendar-days"  href="{{ route('events.list') }}">Events</flux:navlist.item>
                <flux:navlist.item icon="document" href="{{ route('member.invoice') }}">Member Invoice</flux:navlist.item>
            @if ($companyId && is_numeric($companyId))
             <flux:navlist.item icon="user" href="{{ route('livewire.company.add-director', $companyId) }}">
             Directors
             </flux:navlist.item>
            @endif


                  {{--end--}}
    {{-- USERS --}}


   {{-- USER MANAGEMENT --}}
   @role('company_admin')
                  <flux:navlist.group expandable heading="User Management" class="grid">
                    <flux:navlist.item icon="users" badge="{{ $userCount }}" href="{{ route('users.roles') }}">Users</flux:navlist.item>
                    <flux:navlist.item icon="key" badge="{{$roleCount}}" href="{{ route('roles.index') }}">Roles</flux:navlist.item>
                    <flux:navlist.item icon="paper-airplane" badge="2" href="#">Invitations</flux:navlist.item>
                  </flux:navlist.group>
                <flux:navlist.item icon="check-badge" href="{{ route('certificates.index') }}">Certificate</flux:navlist.item>
    {{-- COMPANY MANAGEMENT --}}
                  <flux:navlist.group expandable heading="Company Management" class="grid">
                    <flux:navlist.item icon="plus" href="{{route('admin.create-company')}}">Create Company Profile</flux:navlist.item>
                    <flux:navlist.item icon="user-circle" badge="2" href="#">Contact Person</flux:navlist.item>
                    <flux:navlist.item icon="building-office" badge="{{$companyCount}}" href="{{ route('membership.payments') }}">Member Catalog</flux:navlist.item>
                  </flux:navlist.group>

                                {{-- 📁 EDMS (DOCUMENT MANAGEMENT) --}}
                <flux:navlist.group expandable heading="EDMS" class="grid">
                <flux:navlist.item icon="folder-open" href="{{ route('admin.documents') }}">All Documents</flux:navlist.item>
                <flux:navlist.item icon="arrow-up-tray" href="{{ route('admin.documents.upload') }}">Upload Document</flux:navlist.item>
                </flux:navlist.group>




                {{-- 🧳 EVENTS & PERMITS --}}
                <flux:navlist.group expandable heading="Events & Permits" class="grid">
                <flux:navlist.item icon="calendar-days" href="{{ route('admin.events.create') }}">Events</flux:navlist.item>
                <flux:navlist.item icon="ticket" href="{{ route('admin.permits') }}">UWA Permits</flux:navlist.item>
                </flux:navlist.group>

                {{-- 💼 CRM (CLIENT RELATIONSHIP MANAGEMENT) --}}
                <flux:navlist.group expandable heading="CRM" class="grid">
                <flux:navlist.item icon="bell-alert" href="#">Renewals & Reminders</flux:navlist.item>
                <flux:navlist.item icon="chat-bubble-left-ellipsis" href="#">Client Notes</flux:navlist.item>
                </flux:navlist.group>




                {{-- ⚙️ SYSTEM CONFIGURATION --}}
                <flux:navlist.group expandable heading="System Configuration" class="grid">
                <flux:navlist.item icon="cog-8-tooth" href="#">Settings</flux:navlist.item>
                <flux:navlist.item icon="clipboard-document-list" href="#">Activity Logs</flux:navlist.item>
                <flux:navlist.item icon="cloud-arrow-down" href="#">Backups</flux:navlist.item>
                </flux:navlist.group>
@endrole

            </flux:navlist>

            <flux:spacer />

            {{-- <flux:navlist variant="outline">
                <flux:navlist.item icon="folder-git-2" href="https://github.com/laravel/livewire-starter-kit" target="_blank">
                {{ __('Repository') }}
                </flux:navlist.item>

                <flux:navlist.item icon="book-open-text" href="https://laravel.com/docs/starter-kits#livewire" target="_blank">
                {{ __('Documentation') }}
                </flux:navlist.item>
            </flux:navlist> --}}

            <!-- Desktop User Menu -->
            <flux:dropdown position="bottom" align="start">
                <flux:profile
                    :name="auth()->user()->name"
                    :initials="auth()->user()->initials()"
                    icon-trailing="chevrons-up-down"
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
        @livewireScripts
    </body>
</html>
