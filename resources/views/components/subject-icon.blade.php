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
    $customClass = trim((string) ($attributes->get('class') ?? ''));
    $defaultSize = str_contains($customClass, 'h-') ? '' : 'h-8 w-8';
    $defaultColor = $validColor !== null ? '' : 'text-brand';
    $classString = trim("{$defaultSize} {$defaultColor} {$customClass}");
    $extraAttributes = $validColor !== null ? ['style' => "color: {$validColor};"] : [];
@endphp

{!! svg('heroicon-o-' . $resolved, $classString, $extraAttributes)->toHtml() !!}
