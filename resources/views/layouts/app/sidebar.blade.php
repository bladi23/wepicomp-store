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
                <flux:sidebar.group heading="Gestión" class="grid">
                    <flux:sidebar.item icon="home" :href="route('dashboard')" :current="request()->routeIs('dashboard')" wire:navigate>
                        Resumen
                    </flux:sidebar.item>
                    @if (auth()->user()->isAdmin())
                        <flux:sidebar.item icon="users" :href="route('employees.index')" :current="request()->routeIs('employees.*')" wire:navigate>
                            Empleados
                        </flux:sidebar.item>
                    @endif
                </flux:sidebar.group>
                @if (auth()->user()->isAdmin() || auth()->user()->isEmployee())
                    <flux:sidebar.group heading="Inventario" class="grid">
                        <flux:sidebar.item icon="cube" :href="route('products.index')" :current="request()->routeIs('products.*')" wire:navigate>
                            Productos
                        </flux:sidebar.item>
                        <flux:sidebar.item icon="tag" :href="route('categories.index')" :current="request()->routeIs('categories.*')" wire:navigate>
                            Categorías
                        </flux:sidebar.item>
                        <flux:sidebar.item icon="shopping-bag" :href="route('catalogo')">
                            Ver catálogo
                        </flux:sidebar.item>
                        <flux:sidebar.item icon="clipboard-document-list" :href="route('orders.index')" :current="request()->routeIs('orders.*')" wire:navigate>
                            Pedidos
                        </flux:sidebar.item>
                        <flux:sidebar.item icon="document-text" :href="route('warranty.admin.edit')" :current="request()->routeIs('warranty.admin.*')" wire:navigate>
                            Garantías
                        </flux:sidebar.item>
                    </flux:sidebar.group>
                @endif
                @if (auth()->user()->isCustomer())
                    <flux:sidebar.group heading="Compras" class="grid">
                        <flux:sidebar.item icon="shopping-bag" :href="route('catalogo')">Catálogo</flux:sidebar.item>
                        <flux:sidebar.item icon="shopping-cart" :href="route('cart.index')">Carrito</flux:sidebar.item>
                        @php($unreadOrderMessages = App\Models\OrderMessage::query()->whereHas('order', fn ($query) => $query->where('user_id', auth()->id()))->whereNull('customer_read_at')->count())
                        <flux:sidebar.item icon="clipboard-document-list" :href="route('customer.orders.index')" :current="request()->routeIs('customer.orders.*')" wire:navigate>Mis pedidos y avisos @if($unreadOrderMessages)<span class="ml-auto rounded-full bg-red-600 px-2 py-0.5 text-xs text-white">{{ $unreadOrderMessages }}</span>@endif</flux:sidebar.item>
                    </flux:sidebar.group>
                @endif
            </flux:sidebar.nav>

            <flux:spacer />

            <x-desktop-user-menu class="hidden lg:block" :name="auth()->user()->name" />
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

                    <flux:menu.separator />

                    <flux:menu.radio.group>
                        <flux:menu.item :href="route('profile.edit')" icon="cog" wire:navigate>
                            Configuración
                        </flux:menu.item>
                    </flux:menu.radio.group>

                    <flux:menu.separator />

                    <form method="POST" action="{{ route('logout') }}" class="w-full">
                        @csrf
                        <flux:menu.item
                            as="button"
                            type="submit"
                            icon="arrow-right-start-on-rectangle"
                            class="w-full cursor-pointer"
                            data-test="logout-button"
                        >
                            Cerrar sesión
                        </flux:menu.item>
                    </form>
                </flux:menu>
            </flux:dropdown>
        </flux:header>

        {{ $slot }}

        @persist('toast')
            <flux:toast.group>
                <flux:toast />
            </flux:toast.group>
        @endpersist

        @fluxScripts
    </body>
</html>
