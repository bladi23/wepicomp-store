@props(['banners'])

<section class="mx-auto max-w-7xl px-5 py-12" aria-labelledby="brand-carousel-title">
    <div class="mb-6 flex flex-col justify-between gap-3 sm:flex-row sm:items-end">
        <div>
            <p class="text-sm font-semibold uppercase tracking-widest text-brand-700 dark:text-blue-300">Marcas aliadas</p>
            <h2 id="brand-carousel-title" class="mt-2 text-3xl font-bold">Tecnología de marcas reconocidas</h2>
        </div>
        <p class="max-w-md text-sm text-zinc-500">Selecciona una marca para encontrar sus productos disponibles en nuestro catálogo.</p>
    </div>

    <div data-brand-carousel class="group relative min-h-[330px] overflow-hidden rounded-3xl bg-zinc-950 shadow-xl sm:min-h-[380px]">
        @foreach($banners as $index => $banner)
            <a
                href="{{ route('catalogo', ['marca' => $banner['name']]) }}"
                data-brand-slide
                @class([
                    'absolute inset-0 grid items-center overflow-hidden bg-gradient-to-br p-8 text-white transition duration-700 sm:p-12 lg:grid-cols-[1fr_420px]',
                    'from-indigo-950 via-blue-800 to-cyan-500' => $banner['name'] === 'ASUS',
                    'from-emerald-950 via-teal-700 to-cyan-400' => $banner['name'] === 'DeepCool',
                    'from-zinc-950 via-orange-800 to-amber-500' => $banner['name'] === 'Cougar',
                    'from-slate-950 via-sky-800 to-blue-400' => $banner['name'] === 'Gigabyte',
                    'pointer-events-auto opacity-100' => $index === 0,
                    'pointer-events-none opacity-0' => $index !== 0,
                ])
                aria-hidden="{{ $index === 0 ? 'false' : 'true' }}"
                tabindex="{{ $index === 0 ? '0' : '-1' }}"
            >
                <div class="absolute -right-16 -top-20 h-72 w-72 rounded-full border-[42px] border-white/10"></div>
                <div class="absolute -bottom-28 right-24 h-64 w-64 rotate-45 rounded-[4rem] bg-white/10"></div>
                <div class="relative max-w-2xl">
                    <p class="text-sm font-bold uppercase tracking-[0.25em] text-white/75">{{ $banner['eyebrow'] }}</p>
                    <p class="mt-4 text-5xl font-black tracking-tight sm:text-7xl">{{ $banner['name'] }}</p>
                    <p class="mt-5 max-w-xl text-base leading-7 text-white/85 sm:text-lg">{{ $banner['message'] }}</p>
                    <div class="mt-7 flex flex-wrap items-center gap-3">
                        <span class="rounded-xl bg-white px-5 py-3 text-sm font-bold text-zinc-950">Ver productos →</span>
                        <span class="rounded-full border border-white/30 bg-black/15 px-4 py-2 text-xs font-semibold">
                            {{ $banner['products_count'] > 0 ? $banner['products_count'].' disponibles' : 'Colección próximamente' }}
                        </span>
                    </div>
                </div>
                <div class="relative hidden h-72 items-center justify-center lg:flex">
                    @if($banner['featured_product']?->imageSource())
                        <div class="absolute h-64 w-64 rounded-full bg-white/20 blur-2xl"></div>
                        <img src="{{ $banner['featured_product']->imageSource() }}" alt="Producto {{ $banner['name'] }} disponible en WepiComp" class="relative max-h-72 w-full object-contain drop-shadow-2xl">
                    @else
                        <span class="text-9xl font-black text-white/15" aria-hidden="true">{{ mb_substr($banner['name'], 0, 1) }}</span>
                    @endif
                </div>
            </a>
        @endforeach

        <div class="absolute bottom-5 left-0 right-0 z-10 flex justify-center gap-2">
            @foreach($banners as $index => $banner)
                <button type="button" data-brand-dot="{{ $index }}" aria-label="Mostrar banner de {{ $banner['name'] }}" @class(['h-2.5 rounded-full bg-white transition-all', 'w-8' => $index === 0, 'w-2.5 opacity-50' => $index !== 0])></button>
            @endforeach
        </div>
    </div>
</section>

<script>
    (() => {
        const carousel = document.querySelector('[data-brand-carousel]');
        if (!carousel || carousel.dataset.ready) return;
        carousel.dataset.ready = 'true';

        const slides = [...carousel.querySelectorAll('[data-brand-slide]')];
        const dots = [...carousel.querySelectorAll('[data-brand-dot]')];
        let current = 0;
        let timer;

        const show = (index) => {
            current = index;
            slides.forEach((slide, position) => {
                const active = position === current;
                slide.classList.toggle('opacity-100', active);
                slide.classList.toggle('pointer-events-auto', active);
                slide.classList.toggle('opacity-0', !active);
                slide.classList.toggle('pointer-events-none', !active);
                slide.setAttribute('aria-hidden', active ? 'false' : 'true');
                slide.tabIndex = active ? 0 : -1;
                dots[position].classList.toggle('w-8', active);
                dots[position].classList.toggle('w-2.5', !active);
                dots[position].classList.toggle('opacity-50', !active);
            });
        };

        const start = () => {
            clearInterval(timer);
            timer = setInterval(() => show((current + 1) % slides.length), 3000);
        };

        dots.forEach((dot, index) => dot.addEventListener('click', () => { show(index); start(); }));
        carousel.addEventListener('mouseenter', () => clearInterval(timer));
        carousel.addEventListener('mouseleave', start);
        carousel.addEventListener('focusin', () => clearInterval(timer));
        carousel.addEventListener('focusout', start);
        start();
    })();
</script>
