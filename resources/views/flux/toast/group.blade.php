@blaze(fold: true, safe: ['position'])

@props([
    'position' => 'top center',
    'expanded' => false,
])

<ui-toast-group x-data x-on:toast-show.document="$el.showToast($event.detail)" popover="manual" position="{{ $position }}" {{ $expanded ? 'expanded' : '' }} wire:ignore>
    {{ $slot }}
</ui-toast-group>
