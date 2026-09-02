@props(['sidebar' => false])

<a {{ $attributes->class('inline-flex items-center') }}>
    <x-brand-logo :class="$sidebar ? 'h-8 w-32' : 'h-9 w-36'" />
</a>
