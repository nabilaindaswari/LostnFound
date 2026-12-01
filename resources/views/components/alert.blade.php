@props(['type' => 'success', 'message' => null])

@php
    $flash = $message ?? session($type);
    $styles = $type === 'error'
        ? 'border-red-300 bg-red-50 text-red-700'
        : 'border-secondary bg-hint text-primary';
@endphp

@if ($flash)
    <div class="mb-6 px-4 py-3 rounded-lg border text-sm {{ $styles }}">
        {{ $flash }}
    </div>
@endif
