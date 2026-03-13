<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
        @include('partials.head')
    </head>
    <body class="min-h-screen bg-white dark:bg-zinc-800">
        <flux:sidebar sticky collapsible="mobile" class="border-e border-zinc-200 bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-900">
            <flux:sidebar.header>
                <x-app-logo :sidebar="true" href="{{ route('dashboard') }}" wire:navigate />
                <flux:sidebar.collapse class="lg:hidden" />
            </flux:sidebar.header>

            <flux:sidebar.nav>
                <flux:sidebar.group :heading="__('Platform')" class="grid">
                    <flux:sidebar.item icon="home" :href="route('dashboard')" :current="request()->routeIs('dashboard')" wire:navigate>
                        {{ __('Dashboard') }}
                    </flux:sidebar.item>
                    @if(auth()->check() && auth()->user()->role === 'admin')
                    <flux:sidebar.item icon="building-office-2" :href="route('kamars.index')" :current="request()->routeIs('kamars.*')" wire:navigate>
                        {{ __('Kamar') }}
                    </flux:sidebar.item>
                    <flux:sidebar.item icon="users" :href="route('penghunis.index')" :current="request()->routeIs('penghunis.*')" wire:navigate>
                        {{ __('Penghuni') }}
                    </flux:sidebar.item>
                    <flux:sidebar.item icon="document-text" :href="route('kontraks.index')" :current="request()->routeIs('kontraks.*')" wire:navigate>
                        {{ __('Kontrak Sewa') }}
                    </flux:sidebar.item>
                    <flux:sidebar.item icon="credit-card" :href="route('pembayarans.index')" :current="request()->routeIs('pembayarans.*')" wire:navigate>
                        {{ __('Pembayaran Kos') }}
                    </flux:sidebar.item>
                    <flux:sidebar.item icon="banknotes" :href="route('pengeluarans.index')" :current="request()->routeIs('pengeluarans.*')" wire:navigate>
                        {{ __('Pengeluaran') }}
                    </flux:sidebar.item>
                    <flux:sidebar.item icon="chart-bar" :href="route('laporans.index')" :current="request()->routeIs('laporans.*')" wire:navigate>
                        {{ __('Laporan Laba') }}
                    </flux:sidebar.item>
                    @elseif(auth()->check() && auth()->user()->role === 'penghuni')
                    <flux:sidebar.item icon="document" :href="route('my-kontrak')" :current="request()->routeIs('my-kontrak')" wire:navigate>
                        {{ __('Kontrak Saya') }}
                    </flux:sidebar.item>
                    <flux:sidebar.item icon="banknotes" :href="route('my-tagihan')" :current="request()->routeIs('my-tagihan')" wire:navigate>
                        {{ __('Papan Tagihan') }}
                    </flux:sidebar.item>
                    <flux:sidebar.item icon="clock" :href="route('my-pembayaran')" :current="request()->routeIs('my-pembayaran')" wire:navigate>
                        {{ __('Riwayat Bayar') }}
                    </flux:sidebar.item>
                    @endif
                    
                    <flux:sidebar.item icon="cog" :href="route('profile.edit')" :current="request()->routeIs('profile.edit')" wire:navigate>
                       {{ __('Settings') }}
                    </flux:sidebar.item>
                </flux:sidebar.group>
            </flux:sidebar.nav>

            <flux:spacer />

            <x-desktop-user-menu class="hidden lg:block" :name="auth()->user()->name" />
        </flux:sidebar>

        <!-- Mobile User Menu -->
        <flux:header class="lg:hidden">
            <flux:sidebar.toggle class="lg:hidden" icon="bars-3-bottom-left" inset="left" />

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
                                <flux:avatar
                                    :name="auth()->user()->name"
                                    :initials="auth()->user()->initials()"
                                />

                                <div class="grid flex-1 text-start text-sm leading-tight">
                                    <flux:heading class="truncate">{{ auth()->user()->name }}</flux:heading>
                                    <flux:text class="truncate">{{ auth()->user()->email }}</flux:text>
                                </div>
                            </div>
                        </div>
                    </flux:menu.radio.group>


                    <form method="POST" action="{{ route('logout') }}" class="w-full">
                        @csrf
                        <flux:menu.item
                            as="button"
                            type="submit"
                            icon="arrow-right-start-on-rectangle"
                            class="w-full cursor-pointer"
                            data-test="logout-button"
                        >
                            {{ __('Log out') }}
                        </flux:menu.item>
                    </form>
                </flux:menu>
            </flux:dropdown>
        </flux:header>

        {{ $slot }}

        @fluxScripts
    </body>
</html>
