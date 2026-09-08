@props(['variant' => 'auto'])

<span {{ $attributes->class('inline-flex h-10 w-40 shrink-0 overflow-hidden') }}>
    @if ($variant === 'white')
        <img src="{{ asset('images/brand/wepicomp-logo-white.png') }}" alt="WEPI COMP" class="h-full w-full object-cover object-center">
    @elseif ($variant === 'blue')
        <img src="{{ asset('images/brand/wepicomp-logo-blue.png') }}" alt="WEPI COMP" class="h-full w-full object-cover object-center">
    @else
        <img src="{{ asset('images/brand/wepicomp-logo-blue.png') }}" alt="WEPI COMP" class="h-full w-full object-cover object-center dark:hidden">
        <img src="{{ asset('images/brand/wepicomp-logo-white.png') }}" alt="" aria-hidden="true" class="hidden h-full w-full object-cover object-center dark:block">
    @endif
</span>
