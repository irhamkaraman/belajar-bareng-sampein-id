@props([
    'name' => null,
    'color' => null,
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
        'chat-bubble-left-right',
        'code-bracket',
        'computer-desktop',
        'cpu-chip',
        'heart',
        'map-pin',
        'moon',
        'musical-note',
        'paint-brush',
        'puzzle-piece',
        'sun',
        'trophy',
        'wrench-screwdriver',
    ];
    $resolved = in_array($name, $allowed, true) ? $name : 'book-open';
    $validColor = is_string($color) && preg_match('/^#[0-9A-Fa-f]{6}$/', $color) === 1 ? $color : null;
    $componentAttributes = $validColor !== null
        ? $attributes->merge(['class' => 'h-8 w-8', 'style' => "color: {$validColor};"])
        : $attributes->merge(['class' => 'h-8 w-8 text-brand']);
@endphp

<x-dynamic-component
    :component="'heroicon-o-' . $resolved"
    {{ $componentAttributes }}
/>
