@props(['kind' => 'status', 'value'])

@php
    $maps = [
        'type' => [
            'found' => ['label' => 'found', 'class' => 'bg-hint text-primary'],
            'lost' => ['label' => 'lost', 'class' => 'bg-amber-100 text-amber-800'],
        ],
        'status' => [
            'open' => ['label' => 'open', 'class' => 'bg-emerald-100 text-emerald-800'],
            'claimed' => ['label' => 'claimed', 'class' => 'bg-sky/40 text-primary'],
            'done' => ['label' => 'done', 'class' => 'bg-secondary/15 text-secondary'],
            'closed' => ['label' => 'closed', 'class' => 'bg-red-100 text-red-700'],
        ],
    ];

    $badge = $maps[$kind][$value] ?? ['label' => $value, 'class' => 'bg-secondary/15 text-secondary'];
@endphp

<span {{ $attributes->merge(['class' => 'inline-block text-xs font-medium px-2 py-0.5 rounded ' . $badge['class']]) }}>
    {{ $badge['label'] }}
</span>
