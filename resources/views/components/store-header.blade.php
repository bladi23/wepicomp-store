<header class="border-b border-zinc-200 bg-white/95 backdrop-blur dark:border-zinc-800 dark:bg-zinc-900/95">
    @if(config('company.shipping.free_globally'))<div class="bg-emerald-600 px-4 py-2 text-center text-sm font-semibold text-white">Envíos gratis por tiempo limitado con Tramaco Express</div>@endif
    <div class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-3 px-5 py-4 lg:flex-row">
        <a href="{{ route('home') }}" aria-label="Inicio de WEPI COMP"><x-brand-logo class="h-10 w-40" /></a>
        <nav class="flex flex-wrap items-center justify-center gap-2 text-sm lg:justify-end" aria-label="Navegación principal">
            <a href="{{ route('home') }}" @class(['rounded-lg px-3 py-2 font-medium transition', 'bg-brand-50 text-brand-700 dark:bg-brand-900 dark:text-blue-200' => request()->routeIs('home'), 'text-zinc-600 hover:text-brand-700 dark:text-zinc-300' => ! request()->routeIs('home')])>Inicio</a>
            <a href="{{ route('catalogo') }}" @class(['rounded-lg px-3 py-2 font-medium transition', 'bg-brand-50 text-brand-700 dark:bg-brand-900 dark:text-blue-200' => request()->routeIs('catalogo*'), 'text-zinc-600 hover:text-brand-700 dark:text-zinc-300' => ! request()->routeIs('catalogo*')])>Catálogo</a>
            <a href="{{ route('pc-builder.index') }}" @class(['rounded-lg px-3 py-2 font-semibold transition', 'bg-brand-700 text-white' => request()->routeIs('pc-builder.*'), 'text-brand-700 hover:bg-brand-50 dark:text-blue-300 dark:hover:bg-brand-900' => ! request()->routeIs('pc-builder.*')])>Arma tu PC</a>
            <a href="{{ route('cart.index') }}" class="rounded-lg border border-zinc-200 px-3 py-2 font-medium text-zinc-700 dark:border-zinc-700 dark:text-zinc-200">Carrito ({{ array_sum(session('cart', [])) }})</a>
            @auth
                <a href="{{ route('dashboard') }}" class="rounded-lg bg-brand-700 px-4 py-2 font-semibold text-white">Mi panel</a>
            @else
                <a href="{{ route('login') }}" class="px-2 py-2 font-medium text-zinc-600 dark:text-zinc-300">Ingresar</a>
                <a href="{{ route('register') }}" class="rounded-lg bg-brand-700 px-4 py-2 font-semibold text-white">Crear cuenta</a>
            @endauth
        </nav>
    </div>
</header>
