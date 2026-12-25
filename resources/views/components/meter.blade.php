@props(['product' => null, 'grade' => null, 'large' => false])
@php
    $grade = $grade ?? $product?->condition_grade;
    $level = \App\Support\Label::CONDITION_LEVEL[$grade] ?? 0;
    $label = \App\Support\Label::CONDITION[$grade] ?? $grade;
@endphp
{{-- Motif meteran kondisi: 5 ruas seperti indikator bensin. Teksnya selalu ikut, tidak hanya bentuk. --}}
<span {{ $attributes->class(['meter', 'lg' => $large]) }}>
    <span class="seg" aria-hidden="true">@for ($i = 1; $i <= 5; $i++)<i @class(['on' => $i <= $level]) style="--n: {{ $i }}"></i>@endfor</span>
    <span><span class="sr-only">Kondisi: </span>{{ $label }}</span>
</span>
