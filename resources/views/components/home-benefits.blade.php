<section class="bg-brand-900 py-16 text-white">
    <div class="mx-auto max-w-7xl px-5">
        <div class="text-center"><p class="text-sm font-semibold uppercase tracking-widest text-blue-200">Beneficios WepiComp</p><h2 class="mt-2 text-3xl font-bold">Tu equipo listo, respaldado y bien acompañado</h2></div>
        <div class="mt-9 grid gap-4 sm:grid-cols-2 lg:grid-cols-5">
            @foreach([
                ['🛠️', 'Ensamble profesional gratis', 'Armado y configuración del equipo sin costo adicional.'],
                ['🪟', 'Programas instalados', 'Windows 11 Pro y paquete de Office incluidos con el ensamble.'],
                ['🚚', 'Envíos a todo Ecuador', 'Despachos seguros mediante Tramaco Express.'],
                ['🛡️', 'Garantía y postventa', 'Respaldo local y acompañamiento después de tu compra.'],
                ['🏪', 'Ensamble en directo', 'Observa el armado en cualquiera de nuestras tres sucursales de Santo Domingo.'],
            ] as [$icon, $title, $description])
                <article class="rounded-2xl bg-white p-5 text-center text-zinc-950 shadow-sm"><div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-brand-50 text-2xl" aria-hidden="true">{{ $icon }}</div><h3 class="mt-4 font-bold">{{ $title }}</h3><p class="mt-2 text-sm leading-6 text-zinc-600">{{ $description }}</p></article>
            @endforeach
        </div>
        <p class="mt-6 text-center text-xs text-blue-200">Las licencias, condiciones de instalación y cobertura se coordinan con el asesor según el equipo adquirido.</p>
    </div>
</section>
