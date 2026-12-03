@props([
    'name' => null,
])

@php
    $allowed = [
        'book-open',
        'calculator',
        'beaker',
        'globe-alt',
        'language',
        'shield-check',
        'academic-cap',
        'sparkles',
    ];
    $resolved = in_array($name, $allowed, true) ? $name : 'book-open';
@endphp

<x-dynamic-component
    :component="'heroicon-o-' . $resolved"
    {{ $attributes->merge(['class' => 'h-8 w-8 text-brand']) }}
/>
