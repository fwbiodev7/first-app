@props(['variant' => 'default', 'class' => ''])

@php
    $variants = [
        'default' => 'bg-white border border-gray-200 shadow-sm',
        'bordered' => 'bg-white border-2 border-gray-300 shadow',
        'elevated' => 'bg-white border-none shadow-lg',
   
    ];
    $variantClass = $variants[$variant] ?? $variants['default'];
@endphp

<div {{ $attributes->merge(['class' => "rounded-xl {$variantClass} {$class}"]) }}>
    @isset($header)
        <div class="px-6 py-4 border-b border-gray-200">
            {{ $header }}
        </div>
    @endisset

    <div class="p-6">
        {{ $slot }}
    </div>

    @isset($footer)
        <div class="px-6 py-4 border-t border-gray-200 bg-gray-50 rounded-b-xl">
            {{ $footer }}
        </div>
    @endisset
</div>