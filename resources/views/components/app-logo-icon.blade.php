@props(['alt' => 'Logo ASNVERSE'])

<img
    src="{{ asset('images/brand/logo-192.png') }}"
    alt="{{ $alt }}"
    {{ $attributes->merge(['class' => 'object-contain']) }}
/>
