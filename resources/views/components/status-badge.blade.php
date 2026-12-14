@props(['status' => null])

@php
    $label = $status?->display_name ?: 'No status';
    $isActive = strtolower($label) === 'active';
@endphp

<span {{ $attributes->class(['badge', 'text-bg-success' => $isActive, 'text-bg-secondary' => ! $isActive]) }}>{{ $label }}</span>