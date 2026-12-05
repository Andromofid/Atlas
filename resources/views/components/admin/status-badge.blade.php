@props(['status'])

@php
$map = [
'pending' => 'bg-saffron/30 text-ink',
'confirmed' => 'bg-terracotta/15 text-terracotta-dark',
'completed' => 'bg-sand-dark text-ink-soft',
'cancelled' => 'bg-ink/10 text-ink-soft',
];
@endphp

<span {{ $attributes->class([$map[$status] ?? 'bg-sand-dark text-ink-soft', 'inline-block rounded-full px-2.5 py-1 text-[11px] font-bold uppercase tracking-wide']) }}>
    {{ $status }}
</span>