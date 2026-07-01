@props(['level' => 'h1', 'class' => ''])

<{{ $level }} {{ $attributes->merge(['class' => "font-semibold text-gray-900 {$class}"]) }}>
    {{ $slot }}
</{{ $level }}>