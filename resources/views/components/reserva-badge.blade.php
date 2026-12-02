@props(['estat', 'token' => null])

@php
    $estils = match ($estat) {
        'confirmada' => 'background: #dcfce7; color: #166534; border: 1px solid #bbf7d0;',
        'pendent_confirmacio' => 'background: #fef3c7; color: #92400e; border: 1px solid #fde68a;',
        'rebutjada' => 'background: #fee2e2; color: #991b1b; border: 1px solid #fecaca;',
        default => 'background: #f1f5f9; color: #334155; border: 1px solid #cbd5e1;',
    };
@endphp

<span style="display: inline-flex; align-items: center; gap: 6px; padding: 4px 10px; border-radius: 999px; font-size: 0.8rem; font-weight: 600; {{ $estils }}">
    @if ($token)
        <code style="font-family: monospace; font-weight: 700;">{{ $token }}</code>
        <span>·</span>
    @endif
    <span>{{ $estat }}</span>
</span>
